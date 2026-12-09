<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Requests\Admin\StorePartnerRequest;
use App\Http\Requests\Admin\UpdatePartnerRequest;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CollaboratePartnerController extends AdminController
{
    public function index(Request $request): View
    {
        $query = Partner::where('type', 'collaborator')->ordered();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('website_url', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($trashed = $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $partners = $query->paginate(15)->withQueryString();

        return view('admin.collaborate-partners.index', compact('partners'));
    }

    public function create(): View
    {
        $partner = new Partner;
        $statuses = Status::cases();

        return view('admin.collaborate-partners.create', compact('partner', 'statuses'));
    }

    public function store(StorePartnerRequest $request): RedirectResponse
    {
        try {
            $data = array_merge([
                'type' => 'collaborator',
                'status' => 'active',
                'sort_order' => 0,
            ], $request->validated());
            $data = $this->resolveImageFields($request, $data, ['logo']);

            Partner::create($data);

            return redirect()->route('admin.collaborate-partners.index')
                ->with('success', 'Collaborate Partner created successfully.');
        } catch (\Throwable $e) {
            Log::error('[CollaboratePartnerController] Failed to create', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create. Please try again.')->withInput();
        }
    }

    public function edit(Partner $partner): View
    {
        $statuses = Status::cases();

        return view('admin.collaborate-partners.edit', compact('partner', 'statuses'));
    }

    public function update(UpdatePartnerRequest $request, Partner $partner): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data = $this->resolveImageFields($request, $data, ['logo'], $partner);

            $partner->update(collect($data)->except(['remove_logo'])->toArray());

            return redirect()->route('admin.collaborate-partners.index')
                ->with('success', 'Collaborate Partner updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[CollaboratePartnerController] Failed to update', [
                'error' => $e->getMessage(),
                'partner_id' => $partner->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update. Please try again.')->withInput();
        }
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        try {
            $partner->delete();

            return redirect()->route('admin.collaborate-partners.index')
                ->with('success', 'Collaborate Partner moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[CollaboratePartnerController] Failed to delete', [
                'error' => $e->getMessage(),
                'partner_id' => $partner->id,
            ]);

            return back()->with('error', 'Failed to delete. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            $partner = Partner::onlyTrashed()->findOrFail($id);
            $partner->restore();

            return redirect()->route('admin.collaborate-partners.index', ['trashed' => 1])
                ->with('success', 'Collaborate Partner restored successfully.');
        } catch (\Throwable $e) {
            Log::error('[CollaboratePartnerController] Failed to restore', [
                'error' => $e->getMessage(),
                'partner_id' => $id,
            ]);

            return back()->with('error', 'Failed to restore. Please try again.');
        }
    }
}
