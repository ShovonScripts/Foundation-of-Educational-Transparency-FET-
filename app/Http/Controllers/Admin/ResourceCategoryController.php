<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreResourceCategoryRequest;
use App\Http\Requests\Admin\UpdateResourceCategoryRequest;
use App\Models\ResourceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResourceCategoryController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = ResourceCategory::withCount('resources');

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

        return view('admin.resource-categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.resource-categories.create');
    }

    public function store(StoreResourceCategoryRequest $request): RedirectResponse
    {
        try {
            ResourceCategory::create($request->validated());

            return redirect()->route('admin.resource-categories.index')
                ->with('success', 'Resource category created successfully.');
        } catch (\Throwable $e) {
            Log::error('[ResourceCategoryController] Failed to create resource category', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create resource category. Please try again.')->withInput();
        }
    }

    public function edit(ResourceCategory $resourceCategory): View
    {
        return view('admin.resource-categories.edit', ['category' => $resourceCategory]);
    }

    public function update(UpdateResourceCategoryRequest $request, ResourceCategory $resourceCategory): RedirectResponse
    {
        try {
            $resourceCategory->update($request->validated());

            return redirect()->route('admin.resource-categories.index')
                ->with('success', 'Resource category updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[ResourceCategoryController] Failed to update resource category', [
                'error' => $e->getMessage(),
                'category_id' => $resourceCategory->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update resource category. Please try again.')->withInput();
        }
    }

    public function destroy(ResourceCategory $resourceCategory): RedirectResponse
    {
        try {
            $resourceCategory->delete();

            return redirect()->route('admin.resource-categories.index')
                ->with('success', 'Resource category moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[ResourceCategoryController] Failed to delete resource category', [
                'error' => $e->getMessage(),
                'category_id' => $resourceCategory->id,
            ]);

            return back()->with('error', 'Failed to delete resource category. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        $category = ResourceCategory::onlyTrashed()->findOrFail($id);
        $category->restore();

        return redirect()->route('admin.resource-categories.index', ['trashed' => 1])
            ->with('success', 'Resource category restored successfully.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, ResourceCategory::class, 'admin.resource-categories.index', 'categories moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, ResourceCategory::class, 'admin.resource-categories.index', 'categories restored.');
    }
}
