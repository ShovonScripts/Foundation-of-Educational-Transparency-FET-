<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\EventStatus;
use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreEventRequest;
use App\Http\Requests\Admin\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = Event::query()->with('author');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('venue', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($request->boolean('featured')) {
            $query->where('featured', true);
        }

        if ($request->boolean('upcoming')) {
            $query->upcoming();
        }

        if ($request->boolean('past')) {
            $query->past();
        }

        if ($trashed = $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $sortField = $request->input('sort', 'start_date');
        $sortDir = $request->input('dir', 'desc');
        $allowedSorts = ['title', 'status', 'featured', 'view_count', 'published_at', 'start_date', 'updated_at', 'created_at'];

        if (in_array($sortField, $allowedSorts, true)) {
            $query->orderBy($sortField, $sortDir === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest('start_date');
        }

        $events = $query->paginate(15)->withQueryString();

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        $event = new Event;
        $statuses = EventStatus::cases();

        return view('admin.events.create', compact('event', 'statuses'));
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['author_id'] = Auth::id();
            $data['view_count'] = 0;

            $event = Event::create(collect($data)->except(['gallery_images', 'gallery_captions'])->toArray());

            $this->syncGallery($event, $request->input('gallery_images', []), $request->input('gallery_captions', []));

            return redirect()->route('admin.events.index')
                ->with('success', 'Event created successfully.');
        } catch (\Throwable $e) {
            Log::error('[EventController] Failed to create event', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create event. Please try again.')->withInput();
        }
    }

    public function edit(Event $event): View
    {
        $statuses = EventStatus::cases();
        $event->load('galleries');

        $galleryItems = $event->galleries->map(fn ($g) => [
            'path' => $g->image_path,
            'caption' => $g->caption,
            'id' => $g->id,
            'thumbnail_url' => $g->image_path ? Storage::url($g->image_path) : null,
        ])->values();

        return view('admin.events.edit', compact('event', 'statuses', 'galleryItems'));
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->boolean('remove_thumbnail') && $event->thumbnail) {
                $data['thumbnail'] = null;
            }

            if ($request->boolean('remove_og_image') && $event->og_image) {
                $data['og_image'] = null;
            }

            $event->update(collect($data)->except(['gallery_images', 'gallery_captions', 'remove_thumbnail', 'remove_og_image'])->toArray());

            $this->syncGallery($event, $request->input('gallery_images', []), $request->input('gallery_captions', []));

            return redirect()->route('admin.events.index')
                ->with('success', 'Event updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[EventController] Failed to update event', [
                'error' => $e->getMessage(),
                'event_id' => $event->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update event. Please try again.')->withInput();
        }
    }

    public function destroy(Event $event): RedirectResponse
    {
        try {
            $event->delete();

            return redirect()->route('admin.events.index')
                ->with('success', 'Event moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[EventController] Failed to delete event', [
                'error' => $e->getMessage(),
                'event_id' => $event->id,
            ]);

            return back()->with('error', 'Failed to delete event. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            $event = Event::onlyTrashed()->findOrFail($id);
            $event->restore();

            return redirect()->route('admin.events.index', ['trashed' => 1])
                ->with('success', 'Event restored successfully.');
        } catch (\Throwable $e) {
            Log::error('[EventController] Failed to restore event', [
                'error' => $e->getMessage(),
                'event_id' => $id,
            ]);

            return back()->with('error', 'Failed to restore event. Please try again.');
        }
    }

    public function preview(Event $event): View
    {
        $event->load('galleries');

        return view('admin.events.preview', compact('event'));
    }

    public function duplicate(Event $event): RedirectResponse
    {
        try {
            $event->load('galleries');

            $copy = $event->replicate();
            $copy->title = 'Copy of '.$event->title;
            $copy->slug = Str::slug($copy->title).'-'.Str::random(4);
            $copy->status = EventStatus::Draft;
            $copy->author_id = Auth::id();
            $copy->view_count = 0;
            $copy->save();

            foreach ($event->galleries as $gallery) {
                $copy->galleries()->create([
                    'image_path' => $gallery->image_path,
                    'caption' => $gallery->caption,
                    'sort_order' => $gallery->sort_order,
                ]);
            }

            return redirect()->route('admin.events.edit', $copy)
                ->with('success', 'Event duplicated successfully.');
        } catch (\Throwable $e) {
            Log::error('[EventController] Failed to duplicate event', [
                'error' => $e->getMessage(),
                'original_event_id' => $event->id,
            ]);

            return back()->with('error', 'Failed to duplicate event. Please try again.');
        }
    }

    public function bulkPublish(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Event::class, 'Publish', [
            'status' => EventStatus::Published,
            'published_at' => now(),
        ], 'admin.events.index', 'events published.');
    }

    public function bulkArchive(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Event::class, 'Archive', [
            'status' => EventStatus::Completed,
        ], 'admin.events.index', 'events archived.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, Event::class, 'admin.events.index', 'events moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, Event::class, 'admin.events.index', 'events restored.');
    }

    public function bulkFeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Event::class, 'Feature', [
            'featured' => true,
        ], 'admin.events.index', 'events featured.');
    }

    public function bulkUnfeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Event::class, 'Unfeature', [
            'featured' => false,
        ], 'admin.events.index', 'events unfeatured.');
    }

    protected function syncGallery(Event $event, array $imagePaths, array $captions): void
    {
        $event->galleries()->delete();

        foreach ($imagePaths as $index => $path) {
            $path = trim($path);
            if (empty($path)) {
                continue;
            }

            $event->galleries()->create([
                'image_path' => $path,
                'caption' => $captions[$index] ?? null,
                'sort_order' => $index,
            ]);
        }
    }
}
