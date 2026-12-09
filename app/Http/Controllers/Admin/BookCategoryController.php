<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreBookCategoryRequest;
use App\Http\Requests\Admin\UpdateBookCategoryRequest;
use App\Models\BookCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookCategoryController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = BookCategory::withCount('books');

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

        return view('admin.book-categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.book-categories.create');
    }

    public function store(StoreBookCategoryRequest $request): RedirectResponse
    {
        try {
            BookCategory::create($request->validated());

            return redirect()->route('admin.book-categories.index')
                ->with('success', 'Category created successfully.');
        } catch (\Throwable $e) {
            Log::error('[BookCategoryController] Failed to create category', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create category. Please try again.')->withInput();
        }
    }

    public function edit(BookCategory $bookCategory): View
    {
        return view('admin.book-categories.edit', ['category' => $bookCategory]);
    }

    public function update(UpdateBookCategoryRequest $request, BookCategory $bookCategory): RedirectResponse
    {
        try {
            $bookCategory->update($request->validated());

            return redirect()->route('admin.book-categories.index')
                ->with('success', 'Category updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[BookCategoryController] Failed to update category', [
                'error' => $e->getMessage(),
                'category_id' => $bookCategory->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update category. Please try again.')->withInput();
        }
    }

    public function destroy(BookCategory $bookCategory): RedirectResponse
    {
        try {
            $bookCategory->delete();

            return redirect()->route('admin.book-categories.index')
                ->with('success', 'Category moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[BookCategoryController] Failed to delete category', [
                'error' => $e->getMessage(),
                'category_id' => $bookCategory->id,
            ]);

            return back()->with('error', 'Failed to delete category. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        $category = BookCategory::onlyTrashed()->findOrFail($id);
        $category->restore();

        return redirect()->route('admin.book-categories.index', ['trashed' => 1])
            ->with('success', 'Category restored successfully.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, BookCategory::class, 'admin.book-categories.index', 'categories moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, BookCategory::class, 'admin.book-categories.index', 'categories restored.');
    }
}
