<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\TestimonialStatus;
use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreTestimonialRequest;
use App\Http\Requests\Admin\UpdateTestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class TestimonialController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = Testimonial::query()->ordered();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%")
                    ->orWhere('organization', 'like', "%{$search}%")
                    ->orWhere('quote', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($featured = $request->boolean('featured')) {
            $query->where('featured', true);
        }

        if ($trashed = $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $testimonials = $query->paginate(15)->withQueryString();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        $statuses = TestimonialStatus::cases();

        return view('admin.testimonials.create', compact('statuses'));
    }

    public function store(StoreTestimonialRequest $request): RedirectResponse
    {
        try {
            Testimonial::create($request->validated());

            return redirect()->route('admin.testimonials.index')
                ->with('success', 'Testimonial created successfully.');
        } catch (\Throwable $e) {
            Log::error('[TestimonialController] Failed to create testimonial', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create testimonial. Please try again.')->withInput();
        }
    }

    public function edit(Testimonial $testimonial): View
    {
        $statuses = TestimonialStatus::cases();

        return view('admin.testimonials.edit', compact('testimonial', 'statuses'));
    }

    public function update(UpdateTestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->boolean('remove_photo') && $testimonial->photo) {
                $data['photo'] = null;
            }

            $testimonial->update(collect($data)->except(['remove_photo'])->toArray());

            return redirect()->route('admin.testimonials.index')
                ->with('success', 'Testimonial updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[TestimonialController] Failed to update testimonial', [
                'error' => $e->getMessage(),
                'testimonial_id' => $testimonial->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update testimonial. Please try again.')->withInput();
        }
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        try {
            $testimonial->delete();

            return redirect()->route('admin.testimonials.index')
                ->with('success', 'Testimonial moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[TestimonialController] Failed to delete testimonial', [
                'error' => $e->getMessage(),
                'testimonial_id' => $testimonial->id,
            ]);

            return back()->with('error', 'Failed to delete testimonial. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            $testimonial = Testimonial::onlyTrashed()->findOrFail($id);
            $testimonial->restore();

            return redirect()->route('admin.testimonials.index', ['trashed' => 1])
                ->with('success', 'Testimonial restored successfully.');
        } catch (\Throwable $e) {
            Log::error('[TestimonialController] Failed to restore testimonial', [
                'error' => $e->getMessage(),
                'testimonial_id' => $id,
            ]);

            return back()->with('error', 'Failed to restore testimonial. Please try again.');
        }
    }

    public function preview(Testimonial $testimonial): View
    {
        return view('admin.testimonials.preview', compact('testimonial'));
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, Testimonial::class, 'admin.testimonials.index', 'testimonials moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, Testimonial::class, 'admin.testimonials.index', 'testimonials restored.');
    }

    public function bulkPublish(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Testimonial::class, 'Publish', [
            'status' => TestimonialStatus::Published,
        ], 'admin.testimonials.index', 'testimonials published.');
    }

    public function bulkArchive(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Testimonial::class, 'Archive', [
            'status' => TestimonialStatus::Draft,
        ], 'admin.testimonials.index', 'testimonials archived.');
    }
}
