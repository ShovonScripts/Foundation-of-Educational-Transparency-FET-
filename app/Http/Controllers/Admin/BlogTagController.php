<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreBlogTagRequest;
use App\Http\Requests\Admin\UpdateBlogTagRequest;
use App\Models\BlogTag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogTagController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = BlogTag::withCount('blogs');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($trashed = $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $tags = $query->latest('updated_at')->paginate(15)->withQueryString();

        return view('admin.blog-tags.index', compact('tags'));
    }

    public function create(): View
    {
        return view('admin.blog-tags.create');
    }

    public function store(StoreBlogTagRequest $request): RedirectResponse
    {
        try {
            BlogTag::create($request->validated());

            return redirect()->route('admin.blog-tags.index')
                ->with('success', 'Tag created successfully.');
        } catch (\Throwable $e) {
            Log::error('[BlogTagController] Failed to create tag', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create tag. Please try again.')->withInput();
        }
    }

    public function edit(BlogTag $blogTag): View
    {
        return view('admin.blog-tags.edit', ['tag' => $blogTag]);
    }

    public function update(UpdateBlogTagRequest $request, BlogTag $blogTag): RedirectResponse
    {
        try {
            $blogTag->update($request->validated());

            return redirect()->route('admin.blog-tags.index')
                ->with('success', 'Tag updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[BlogTagController] Failed to update tag', [
                'error' => $e->getMessage(),
                'tag_id' => $blogTag->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update tag. Please try again.')->withInput();
        }
    }

    public function destroy(BlogTag $blogTag): RedirectResponse
    {
        try {
            $blogTag->delete();

            return redirect()->route('admin.blog-tags.index')
                ->with('success', 'Tag moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[BlogTagController] Failed to delete tag', [
                'error' => $e->getMessage(),
                'tag_id' => $blogTag->id,
            ]);

            return back()->with('error', 'Failed to delete tag. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        $tag = BlogTag::onlyTrashed()->findOrFail($id);
        $tag->restore();

        return redirect()->route('admin.blog-tags.index', ['trashed' => 1])
            ->with('success', 'Tag restored successfully.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, BlogTag::class, 'admin.blog-tags.index', 'tags moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, BlogTag::class, 'admin.blog-tags.index', 'tags restored.');
    }
}
