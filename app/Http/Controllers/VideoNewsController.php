<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\FetVideoNews;

class VideoNewsController extends Controller
{
    public function index()
    {
        $videos = FetVideoNews::published()->latestPublished()
            ->select('id', 'title', 'slug', 'description', 'youtube_id', 'thumbnail_url', 'channel_name', 'published_at', 'featured')
            ->paginate(12);

        return view('pages.videos.index', compact('videos'));
    }

    public function show(FetVideoNews $videoNews)
    {
        if ($videoNews->status !== ContentStatus::Published) {
            abort(404);
        }

        $videoNews->increment('view_count');

        $related = FetVideoNews::published()
            ->where('id', '!=', $videoNews->id)
            ->latestPublished()
            ->select('id', 'title', 'slug', 'youtube_id', 'thumbnail_url', 'published_at')
            ->take(6)
            ->get();

        return view('pages.videos.show', compact('videoNews', 'related'));
    }
}
