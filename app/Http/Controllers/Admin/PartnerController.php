<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PartnerType;
use App\Enums\Status;
use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StorePartnerRequest;
use App\Http\Requests\Admin\UpdatePartnerRequest;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PartnerController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = Partner::query()->ordered();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('website_url', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($trashed = $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $partners = $query->paginate(15)->withQueryString();

        return view('admin.partners.index', compact('partners'));
    }

    public function create(): View
    {
        $partner = new Partner;
        $statuses = Status::cases();
        $types = PartnerType::cases();

        return view('admin.partners.create', compact('partner', 'statuses', 'types'));
    }

    public function store(StorePartnerRequest $request): RedirectResponse
    {
        try {
            $data = array_merge([
                'type' => 'partner',
                'status' => 'active',
                'sort_order' => 0,
            ], $request->validated());
            $data = $this->resolveImageFields($request, $data, ['logo']);

            Partner::create($data);

            return redirect()->back()
                ->with('success', 'Partner created successfully.');
        } catch (\Throwable $e) {
            Log::error('[PartnerController] Failed to create partner', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create partner. Please try again.')->withInput();
        }
    }

    public function edit(Partner $partner): View
    {
        $statuses = Status::cases();
        $types = PartnerType::cases();

        return view('admin.partners.edit', compact('partner', 'statuses', 'types'));
    }

    public function update(UpdatePartnerRequest $request, Partner $partner): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data = $this->resolveImageFields($request, $data, ['logo'], $partner);

            $partner->update(collect($data)->except(['remove_logo'])->toArray());

            return redirect()->back()
                ->with('success', 'Partner updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[PartnerController] Failed to update partner', [
                'error' => $e->getMessage(),
                'partner_id' => $partner->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update partner. Please try again.')->withInput();
        }
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        try {
            $partner->delete();

            return redirect()->route('admin.partners.index')
                ->with('success', 'Partner moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[PartnerController] Failed to delete partner', [
                'error' => $e->getMessage(),
                'partner_id' => $partner->id,
            ]);

            return back()->with('error', 'Failed to delete partner. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            $partner = Partner::onlyTrashed()->findOrFail($id);
            $partner->restore();

            return redirect()->route('admin.partners.index', ['trashed' => 1])
                ->with('success', 'Partner restored successfully.');
        } catch (\Throwable $e) {
            Log::error('[PartnerController] Failed to restore partner', [
                'error' => $e->getMessage(),
                'partner_id' => $id,
            ]);

            return back()->with('error', 'Failed to restore partner. Please try again.');
        }
    }

    public function preview(Partner $partner): View
    {
        return view('admin.partners.preview', compact('partner'));
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, Partner::class, 'admin.partners.index', 'partners moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, Partner::class, 'admin.partners.index', 'partners restored.');
    }

    public function bulkActivate(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Partner::class, 'Activate', [
            'status' => Status::Active,
        ], 'admin.partners.index', 'partners activated.');
    }

    public function bulkDeactivate(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Partner::class, 'Deactivate', [
            'status' => Status::Inactive,
        ], 'admin.partners.index', 'partners deactivated.');
    }
}
