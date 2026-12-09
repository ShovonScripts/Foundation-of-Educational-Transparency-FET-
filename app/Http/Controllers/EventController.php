<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::published()
            ->select('id', 'title', 'slug', 'short_description', 'thumbnail', 'banner_image', 'venue', 'start_date', 'end_date', 'featured', 'published_at')
            ->with('author:id,name')
            ->orderBy('start_date')
            ->paginate((int) config('fet.events.per_page', 9));

        return view('pages.events', compact('events'));
    }

    public function show(Event $event)
    {
        if ($event->status !== EventStatus::Published) {
            abort(404);
        }

        $event->load(['author:id,name', 'galleries']);

        $upcomingEvents = Event::published()
            ->where('id', '!=', $event->id)
            ->where('start_date', '>=', now())
            ->select('id', 'title', 'slug', 'short_description', 'thumbnail', 'venue', 'start_date')
            ->orderBy('start_date')
            ->take(3)
            ->get();

        return view('pages.event-detail', compact('event', 'upcomingEvents'));
    }
}
