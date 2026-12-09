<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StorePageRequest;
use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\Page;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = Page::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($trashed = $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $pages = $query->latest('updated_at')->paginate(15)->withQueryString();

        return view('admin.pages.index', compact('pages', 'search', 'status', 'trashed'));
    }

    public function create(): View
    {
        $page = new Page;
        $templates = $this->getTemplates();
        $statuses = ContentStatus::cases();

        return view('admin.pages.create', compact('page', 'templates', 'statuses'));
    }

    public function store(StorePageRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['author_id'] = Auth::id();

            if ($request->hasFile('og_image')) {
                $data['og_image'] = app(MediaService::class)->store($request->file('og_image'));
            }

            Page::create($data);

            return redirect()->route('admin.pages.index')
                ->with('success', 'Page created successfully.');
        } catch (\Throwable $e) {
            Log::error('[PageController] Failed to create page', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create page. Please try again.')->withInput();
        }
    }

    public function edit(Page $page): View
    {
        $templates = $this->getTemplates();
        $statuses = ContentStatus::cases();

        return view('admin.pages.edit', compact('page', 'templates', 'statuses'));
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('og_image')) {
                if ($page->og_image && Storage::exists($page->og_image)) {
                    Storage::delete($page->og_image);
                }
                $data['og_image'] = app(MediaService::class)->store($request->file('og_image'));
            }

            if ($request->boolean('remove_og_image') && $page->og_image) {
                if (Storage::exists($page->og_image)) {
                    Storage::delete($page->og_image);
                }
                $data['og_image'] = null;
            }

            $page->update($data);

            return redirect()->route('admin.pages.index')
                ->with('success', 'Page updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[PageController] Failed to update page', [
                'error' => $e->getMessage(),
                'page_id' => $page->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update page. Please try again.')->withInput();
        }
    }

    public function destroy(Page $page): RedirectResponse
    {
        try {
            $page->delete();

            return redirect()->route('admin.pages.index')
                ->with('success', 'Page moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[PageController] Failed to delete page', [
                'error' => $e->getMessage(),
                'page_id' => $page->id,
            ]);

            return back()->with('error', 'Failed to delete page. Please try again.');
        }
    }

    public function restore(Page $page): RedirectResponse
    {
        try {
            $page->restore();

            return redirect()->route('admin.pages.index', ['trashed' => 1])
                ->with('success', 'Page restored successfully.');
        } catch (\Throwable $e) {
            Log::error('[PageController] Failed to restore page', [
                'error' => $e->getMessage(),
                'page_id' => $page->id,
            ]);

            return back()->with('error', 'Failed to restore page. Please try again.');
        }
    }

    public function preview(Page $page): View
    {
        return view('admin.pages.preview', compact('page'));
    }

    public function duplicate(Page $page): RedirectResponse
    {
        try {
            $copy = $page->replicate();
            $copy->title = 'Copy of '.$page->title;
            $copy->slug = Str::slug($copy->title).'-'.Str::random(4);
            $copy->status = ContentStatus::Draft;
            $copy->author_id = Auth::id();
            $copy->view_count = 0;
            $copy->save();

            return redirect()->route('admin.pages.edit', $copy)
                ->with('success', 'Page duplicated successfully.');
        } catch (\Throwable $e) {
            Log::error('[PageController] Failed to duplicate page', [
                'error' => $e->getMessage(),
                'original_page_id' => $page->id,
            ]);

            return back()->with('error', 'Failed to duplicate page. Please try again.');
        }
    }

    public function uploadImage(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'upload' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            ]);

            $path = app(MediaService::class)->store($request->file('upload'));

            return response()->json([
                'url' => Storage::url($path),
            ]);
        } catch (\Throwable $e) {
            Log::error('[PageController] Failed to upload image', [
                'error' => $e->getMessage(),
            ]);

            return response()->json(['error' => 'Failed to upload image.'], 500);
        }
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, Page::class, 'admin.pages.index', 'pages moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, Page::class, 'admin.pages.index', 'pages restored.');
    }

    public function bulkPublish(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Page::class, 'Publish', [
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ], 'admin.pages.index', 'pages published.');
    }

    public function bulkArchive(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Page::class, 'Archive', [
            'status' => ContentStatus::Archived,
        ], 'admin.pages.index', 'pages archived.');
    }

    protected function getTemplates(): array
    {
        return [
            'default' => 'Default',
            'full-width' => 'Full Width',
            'landing' => 'Landing Page',
            'blank' => 'Blank',
        ];
    }
}
