<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AnnouncementController extends AdminController
{
    public function index(Request $request): View
    {
        $query = Announcement::query()->ordered();

        if ($search = $request->get('search')) {
            $query->where('content', 'like', "%{$search}%");
        }

        if ($request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $announcements = $query->paginate(15)->withQueryString();

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        return view('admin.announcements.create');
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        try {
            Announcement::create($request->validated());

            $this->forgetCache();

            return redirect()->route('admin.announcements.index')
                ->with('success', 'Announcement created successfully.');
        } catch (\Throwable $e) {
            Log::error('Failed to create announcement', ['error' => $e->getMessage()]);

            return back()->with('error', 'Failed to create announcement. Please try again.')->withInput();
        }
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        try {
            $announcement->update($request->validated());

            $this->forgetCache();

            return redirect()->route('admin.announcements.index')
                ->with('success', 'Announcement updated successfully.');
        } catch (\Throwable $e) {
            Log::error('Failed to update announcement', ['error' => $e->getMessage()]);

            return back()->with('error', 'Failed to update announcement. Please try again.')->withInput();
        }
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        try {
            $announcement->delete();

            $this->forgetCache();

            return redirect()->route('admin.announcements.index')
                ->with('success', 'Announcement moved to trash.');
        } catch (\Throwable $e) {
            Log::error('Failed to delete announcement', ['error' => $e->getMessage()]);

            return back()->with('error', 'Failed to delete announcement. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        $announcement = Announcement::onlyTrashed()->findOrFail($id);
        $announcement->restore();

        $this->forgetCache();

        return redirect()->route('admin.announcements.index', ['trashed' => 1])
            ->with('success', 'Announcement restored successfully.');
    }

    protected function forgetCache(): void
    {
        Cache::forget('active_announcements');
    }
}
