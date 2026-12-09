<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreBlogCategoryRequest;
use App\Http\Requests\Admin\UpdateBlogCategoryRequest;
use App\Models\BlogCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogCategoryController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = BlogCategory::withCount('blogs');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($trashed = $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $categories = $query->latest('updated_at')->paginate(15)->withQueryString();

        return view('admin.blog-categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.blog-categories.create');
    }

    public function store(StoreBlogCategoryRequest $request): RedirectResponse
    {
        try {
            BlogCategory::create($request->validated());

            return redirect()->route('admin.blog-categories.index')
                ->with('success', 'Category created successfully.');
        } catch (\Throwable $e) {
            Log::error('[BlogCategoryController] Failed to create category', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create category. Please try again.')->withInput();
        }
    }

    public function edit(BlogCategory $blogCategory): View
    {
        return view('admin.blog-categories.edit', ['category' => $blogCategory]);
    }

    public function update(UpdateBlogCategoryRequest $request, BlogCategory $blogCategory): RedirectResponse
    {
        try {
            $blogCategory->update($request->validated());

            return redirect()->route('admin.blog-categories.index')
                ->with('success', 'Category updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[BlogCategoryController] Failed to update category', [
                'error' => $e->getMessage(),
                'category_id' => $blogCategory->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update category. Please try again.')->withInput();
        }
    }

    public function destroy(BlogCategory $blogCategory): RedirectResponse
    {
        try {
            $blogCategory->delete();

            return redirect()->route('admin.blog-categories.index')
                ->with('success', 'Category moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[BlogCategoryController] Failed to delete category', [
                'error' => $e->getMessage(),
                'category_id' => $blogCategory->id,
            ]);

            return back()->with('error', 'Failed to delete category. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        $category = BlogCategory::onlyTrashed()->findOrFail($id);
        $category->restore();

        return redirect()->route('admin.blog-categories.index', ['trashed' => 1])
            ->with('success', 'Category restored successfully.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, BlogCategory::class, 'admin.blog-categories.index', 'categories moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, BlogCategory::class, 'admin.blog-categories.index', 'categories restored.');
    }
}
