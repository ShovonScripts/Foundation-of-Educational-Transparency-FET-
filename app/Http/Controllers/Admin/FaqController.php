<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreFaqRequest;
use App\Http\Requests\Admin\UpdateFaqRequest;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class FaqController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = Faq::query()->ordered();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%{$search}%")
                    ->orWhere('answer', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($trashed = $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $faqs = $query->paginate(15)->withQueryString();

        return view('admin.faqs.index', compact('faqs'));
    }

    public function create(): View
    {
        $faq = new Faq;
        $statuses = Status::cases();

        return view('admin.faqs.create', compact('faq', 'statuses'));
    }

    public function store(StoreFaqRequest $request): RedirectResponse
    {
        try {
            Faq::create($request->validated());

            return redirect()->route('admin.faqs.index')
                ->with('success', 'FAQ created successfully.');
        } catch (\Throwable $e) {
            Log::error('[FaqController] Failed to create FAQ', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create FAQ. Please try again.')->withInput();
        }
    }

    public function edit(Faq $faq): View
    {
        $statuses = Status::cases();

        return view('admin.faqs.edit', compact('faq', 'statuses'));
    }

    public function update(UpdateFaqRequest $request, Faq $faq): RedirectResponse
    {
        try {
            $faq->update($request->validated());

            return redirect()->route('admin.faqs.index')
                ->with('success', 'FAQ updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[FaqController] Failed to update FAQ', [
                'error' => $e->getMessage(),
                'faq_id' => $faq->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update FAQ. Please try again.')->withInput();
        }
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        try {
            $faq->delete();

            return redirect()->route('admin.faqs.index')
                ->with('success', 'FAQ moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[FaqController] Failed to delete FAQ', [
                'error' => $e->getMessage(),
                'faq_id' => $faq->id,
            ]);

            return back()->with('error', 'Failed to delete FAQ. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            $faq = Faq::onlyTrashed()->findOrFail($id);
            $faq->restore();

            return redirect()->route('admin.faqs.index', ['trashed' => 1])
                ->with('success', 'FAQ restored successfully.');
        } catch (\Throwable $e) {
            Log::error('[FaqController] Failed to restore FAQ', [
                'error' => $e->getMessage(),
                'faq_id' => $id,
            ]);

            return back()->with('error', 'Failed to restore FAQ. Please try again.');
        }
    }

    public function forceDelete(int $id): RedirectResponse
    {
        try {
            $faq = Faq::onlyTrashed()->findOrFail($id);
            $faq->forceDelete();

            return redirect()->route('admin.faqs.index', ['trashed' => 1])
                ->with('success', 'FAQ permanently deleted.');
        } catch (\Throwable $e) {
            Log::error('[FaqController] Failed to force delete FAQ', [
                'error' => $e->getMessage(),
                'faq_id' => $id,
            ]);

            return back()->with('error', 'Failed to permanently delete FAQ. Please try again.');
        }
    }

    public function preview(Faq $faq): View
    {
        return view('admin.faqs.preview', compact('faq'));
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, Faq::class, 'admin.faqs.index', 'FAQs moved to trash.');
    }

    public function bulkForceDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkForceDeleteAction($request, Faq::class, 'admin.faqs.index', 'FAQs permanently deleted.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, Faq::class, 'admin.faqs.index', 'FAQs restored.');
    }

    public function bulkPublish(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Faq::class, 'Publish', [
            'status' => Status::Active,
        ], 'admin.faqs.index', 'FAQs published.');
    }

    public function bulkArchive(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Faq::class, 'Archive', [
            'status' => Status::Inactive,
        ], 'admin.faqs.index', 'FAQs archived.');
    }
}
