<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreProgramRequest;
use App\Http\Requests\Admin\UpdateProgramRequest;
use App\Models\Program;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProgramController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = Program::query()->with('author');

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

        if ($trashed = $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $sortField = $request->input('sort', 'updated_at');
        $sortDir = $request->input('dir', 'desc');
        $allowedSorts = ['title', 'status', 'featured', 'view_count', 'published_at', 'updated_at', 'created_at'];

        if (in_array($sortField, $allowedSorts, true)) {
            $query->orderBy($sortField, $sortDir === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest('updated_at');
        }

        $programs = $query->paginate(15)->withQueryString();

        return view('admin.programs.index', compact('programs'));
    }

    public function create(): View
    {
        $program = new Program;
        $statuses = ContentStatus::cases();

        return view('admin.programs.create', compact('program', 'statuses'));
    }

    public function store(StoreProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['author_id'] = Auth::id();
        $data['view_count'] = 0;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = app(MediaService::class)->store($request->file('thumbnail'));
        }

        if ($request->hasFile('og_image')) {
            $data['og_image'] = app(MediaService::class)->store($request->file('og_image'));
        }

        Program::create($data);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program created successfully.');
    }

    public function edit(Program $program): View
    {
        $statuses = ContentStatus::cases();

        return view('admin.programs.edit', compact('program', 'statuses'));
    }

    public function update(UpdateProgramRequest $request, Program $program): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = app(MediaService::class)->store($request->file('thumbnail'));
        }

        if ($request->hasFile('og_image')) {
            $data['og_image'] = app(MediaService::class)->store($request->file('og_image'));
        }

        if ($request->boolean('remove_thumbnail') && $program->thumbnail) {
            $data['thumbnail'] = null;
        }

        if ($request->boolean('remove_og_image') && $program->og_image) {
            $data['og_image'] = null;
        }

        $program->update(collect($data)->except(['remove_thumbnail', 'remove_og_image'])->toArray());

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program updated successfully.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $program->delete();

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program moved to trash.');
    }

    public function restore(int $id): RedirectResponse
    {
        $program = Program::onlyTrashed()->findOrFail($id);
        $program->restore();

        return redirect()->route('admin.programs.index', ['trashed' => 1])
            ->with('success', 'Program restored successfully.');
    }

    public function preview(Program $program): View
    {
        return view('admin.programs.preview', compact('program'));
    }

    public function duplicate(Program $program): RedirectResponse
    {
        $copy = $program->replicate();
        $copy->title = 'Copy of '.$program->title;
        $copy->slug = Str::slug($copy->title).'-'.Str::random(4);
        $copy->status = ContentStatus::Draft;
        $copy->author_id = Auth::id();
        $copy->view_count = 0;
        $copy->save();

        return redirect()->route('admin.programs.edit', $copy)
            ->with('success', 'Program duplicated successfully.');
    }

    public function bulkPublish(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Program::class, 'Publish', [
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ], 'admin.programs.index', 'programs published.');
    }

    public function bulkArchive(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Program::class, 'Archive', [
            'status' => ContentStatus::Archived,
        ], 'admin.programs.index', 'programs archived.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, Program::class, 'admin.programs.index', 'programs moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, Program::class, 'admin.programs.index', 'programs restored.');
    }

    public function bulkFeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Program::class, 'Feature', [
            'featured' => true,
        ], 'admin.programs.index', 'programs featured.');
    }

    public function bulkUnfeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Program::class, 'Unfeature', [
            'featured' => false,
        ], 'admin.programs.index', 'programs unfeatured.');
    }
}
