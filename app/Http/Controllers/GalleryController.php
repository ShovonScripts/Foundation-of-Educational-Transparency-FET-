<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\GalleryAlbum;

class GalleryController extends Controller
{
    public function index()
    {
        $albums = GalleryAlbum::published()->latestPublished()
            ->select('id', 'title', 'slug', 'description', 'cover_image', 'published_at')
            ->withCount('images')
            ->with('author:id,name')
            ->paginate((int) config('fet.gallery.per_page', 12));

        return view('pages.gallery', compact('albums'));
    }

    public function show(GalleryAlbum $album)
    {
        if ($album->status !== ContentStatus::Published) {
            abort(404);
        }

        $album->load('images');

        return view('pages.gallery-detail', compact('album'));
    }
}
