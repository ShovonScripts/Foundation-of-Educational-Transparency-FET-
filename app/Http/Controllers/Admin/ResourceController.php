<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreResourceRequest;
use App\Http\Requests\Admin\UpdateResourceRequest;
use App\Models\Resource;
use App\Models\ResourceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ResourceController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = Resource::query()->with('author', 'category');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($request->boolean('featured')) {
            $query->where('featured', true);
        }

        if ($categoryId = $request->input('category')) {
            $query->where('resource_category_id', $categoryId);
        }

        if ($fileType = $request->input('file_type')) {
            $query->where('file_type', $fileType);
        }

        if ($trashed = $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $sortField = $request->input('sort', 'updated_at');
        $sortDir = $request->input('dir', 'desc');
        $allowedSorts = ['title', 'status', 'featured', 'download_count', 'published_at', 'updated_at', 'created_at'];

        if (in_array($sortField, $allowedSorts, true)) {
            $query->orderBy($sortField, $sortDir === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest('updated_at');
        }

        $resources = $query->paginate(15)->withQueryString();
        $categories = ResourceCategory::where('status', 'active')->orderBy('name')->pluck('name', 'id');
        $fileTypes = Resource::select('file_type')->distinct()->whereNotNull('file_type')->orderBy('file_type')->pluck('file_type');

        return view('admin.resources.index', compact('resources', 'categories', 'fileTypes'));
    }

    public function create(): View
    {
        $resource = new Resource;
        $statuses = ContentStatus::cases();
        $categories = ResourceCategory::where('status', 'active')->orderBy('name')->pluck('name', 'id');

        return view('admin.resources.create', compact('resource', 'statuses', 'categories'));
    }

    public function store(StoreResourceRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['author_id'] = Auth::id();
            $data['download_count'] = 0;

            $this->resolveFileMetadata($data);

            Resource::create($data);

            return redirect()->route('admin.resources.index')
                ->with('success', 'Resource created successfully.');
        } catch (\Throwable $e) {
            Log::error('[ResourceController] Failed to create resource', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create resource. Please try again.')->withInput();
        }
    }

    public function edit(Resource $resource): View
    {
        $statuses = ContentStatus::cases();
        $categories = ResourceCategory::where('status', 'active')->orderBy('name')->pluck('name', 'id');

        return view('admin.resources.edit', compact('resource', 'statuses', 'categories'));
    }

    public function update(UpdateResourceRequest $request, Resource $resource): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->boolean('remove_file') && $resource->file_path) {
                $data['file_path'] = null;
                $data['file_type'] = null;
                $data['file_size'] = null;
            }

            if ($request->boolean('remove_thumbnail') && $resource->thumbnail) {
                $data['thumbnail'] = null;
            }

            if ($request->boolean('remove_og_image') && $resource->og_image) {
                $data['og_image'] = null;
            }

            $this->resolveFileMetadata($data);

            $resource->update(collect($data)->except(['remove_file', 'remove_thumbnail', 'remove_og_image'])->toArray());

            return redirect()->route('admin.resources.index')
                ->with('success', 'Resource updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[ResourceController] Failed to update resource', [
                'error' => $e->getMessage(),
                'resource_id' => $resource->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update resource. Please try again.')->withInput();
        }
    }

    public function destroy(Resource $resource): RedirectResponse
    {
        try {
            $resource->delete();

            return redirect()->route('admin.resources.index')
                ->with('success', 'Resource moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[ResourceController] Failed to delete resource', [
                'error' => $e->getMessage(),
                'resource_id' => $resource->id,
            ]);

            return back()->with('error', 'Failed to delete resource. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            $resource = Resource::onlyTrashed()->findOrFail($id);
            $resource->restore();

            return redirect()->route('admin.resources.index', ['trashed' => 1])
                ->with('success', 'Resource restored successfully.');
        } catch (\Throwable $e) {
            Log::error('[ResourceController] Failed to restore resource', [
                'error' => $e->getMessage(),
                'resource_id' => $id,
            ]);

            return back()->with('error', 'Failed to restore resource. Please try again.');
        }
    }

    public function preview(Resource $resource): View
    {
        $resource->load('author', 'category');

        return view('admin.resources.preview', compact('resource'));
    }

    public function duplicate(Resource $resource): RedirectResponse
    {
        try {
            $copy = $resource->replicate();
            $copy->title = 'Copy of '.$resource->title;
            $copy->slug = Str::slug($copy->title).'-'.Str::random(4);
            $copy->status = ContentStatus::Draft;
            $copy->author_id = Auth::id();
            $copy->download_count = 0;
            $copy->save();

            return redirect()->route('admin.resources.edit', $copy)
                ->with('success', 'Resource duplicated successfully.');
        } catch (\Throwable $e) {
            Log::error('[ResourceController] Failed to duplicate resource', [
                'error' => $e->getMessage(),
                'original_resource_id' => $resource->id,
            ]);

            return back()->with('error', 'Failed to duplicate resource. Please try again.');
        }
    }

    public function bulkPublish(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Resource::class, 'Publish', [
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ], 'admin.resources.index', 'resources published.');
    }

    public function bulkArchive(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Resource::class, 'Archive', [
            'status' => ContentStatus::Archived,
        ], 'admin.resources.index', 'resources archived.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, Resource::class, 'admin.resources.index', 'resources moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, Resource::class, 'admin.resources.index', 'resources restored.');
    }

    public function bulkFeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Resource::class, 'Feature', [
            'featured' => true,
        ], 'admin.resources.index', 'resources featured.');
    }

    public function bulkUnfeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Resource::class, 'Unfeature', [
            'featured' => false,
        ], 'admin.resources.index', 'resources unfeatured.');
    }

    protected function resolveFileMetadata(array &$data): void
    {
        if (! empty($data['file_path'])) {
            $path = $data['file_path'];
            if (Storage::exists($path)) {
                $data['file_type'] ??= Storage::mimeType($path) ?: pathinfo($path, PATHINFO_EXTENSION);
                $data['file_size'] ??= Storage::size($path);
            }
        }
    }
}
