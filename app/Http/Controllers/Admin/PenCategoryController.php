<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StorePenCategoryRequest;
use App\Http\Requests\Admin\UpdatePenCategoryRequest;
use App\Models\PenCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenCategoryController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = PenCategory::withCount('articles');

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

        return view('admin.pen-categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.pen-categories.create');
    }

    public function store(StorePenCategoryRequest $request): RedirectResponse
    {
        try {
            PenCategory::create($request->validated());

            return redirect()->route('admin.pen-categories.index')
                ->with('success', 'Category created successfully.');
        } catch (\Throwable $e) {
            Log::error('[PenCategoryController] Failed to create category', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create category. Please try again.')->withInput();
        }
    }

    public function edit(PenCategory $penCategory): View
    {
        return view('admin.pen-categories.edit', ['category' => $penCategory]);
    }

    public function update(UpdatePenCategoryRequest $request, PenCategory $penCategory): RedirectResponse
    {
        try {
            $penCategory->update($request->validated());

            return redirect()->route('admin.pen-categories.index')
                ->with('success', 'Category updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[PenCategoryController] Failed to update category', [
                'error' => $e->getMessage(),
                'category_id' => $penCategory->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update category. Please try again.')->withInput();
        }
    }

    public function destroy(PenCategory $penCategory): RedirectResponse
    {
        try {
            $penCategory->delete();

            return redirect()->route('admin.pen-categories.index')
                ->with('success', 'Category moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[PenCategoryController] Failed to delete category', [
                'error' => $e->getMessage(),
                'category_id' => $penCategory->id,
            ]);

            return back()->with('error', 'Failed to delete category. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        $category = PenCategory::onlyTrashed()->findOrFail($id);
        $category->restore();

        return redirect()->route('admin.pen-categories.index', ['trashed' => 1])
            ->with('success', 'Category restored successfully.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, PenCategory::class, 'admin.pen-categories.index', 'categories moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, PenCategory::class, 'admin.pen-categories.index', 'categories restored.');
    }
}
