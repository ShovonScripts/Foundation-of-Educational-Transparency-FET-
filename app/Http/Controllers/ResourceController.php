<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Resource;

class ResourceController extends Controller
{
    public function index()
    {
        $resources = Resource::published()->latestPublished()
            ->select('id', 'title', 'slug', 'short_description', 'description', 'file_type', 'file_size', 'thumbnail', 'external_url', 'resource_category_id', 'download_count', 'published_at')
            ->with('category:id,name')
            ->paginate((int) config('fet.resources.per_page', 12));

        return view('pages.resources', compact('resources'));
    }

    public function show(Resource $resource)
    {
        if ($resource->status !== ContentStatus::Published) {
            abort(404);
        }

        $resource->increment('download_count');

        return view('pages.resource-detail', compact('resource'));
    }
}
