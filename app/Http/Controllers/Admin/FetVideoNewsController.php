<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreFetVideoNewsRequest;
use App\Http\Requests\Admin\UpdateFetVideoNewsRequest;
use App\Models\FetVideoNews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class FetVideoNewsController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = FetVideoNews::query()->with('author');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('channel_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($request->boolean('featured')) {
            $query->where('featured', true);
        }

        if ($trashed = $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $sortField = $request->input('sort', 'published_at');
        $sortDir = $request->input('dir', 'desc');
        $allowedSorts = ['title', 'status', 'featured', 'view_count', 'published_at', 'updated_at', 'created_at'];

        if (in_array($sortField, $allowedSorts, true)) {
            $query->orderBy($sortField, $sortDir === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest('published_at');
        }

        $videos = $query->paginate(15)->withQueryString();

        return view('admin.video-news.index', compact('videos'));
    }

    public function create(): View
    {
        $video = new FetVideoNews;
        $statuses = ContentStatus::cases();

        return view('admin.video-news.create', compact('video', 'statuses'));
    }

    public function store(StoreFetVideoNewsRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['author_id'] = Auth::id();
            $data['view_count'] = 0;

            $youtubeId = $this->extractYoutubeId($data['youtube_url']);
            if ($youtubeId) {
                $data['youtube_id'] = $youtubeId;
                $data['thumbnail_url'] = "https://img.youtube.com/vi/{$youtubeId}/hqdefault.jpg";

                $oembed = $this->fetchOembed($data['youtube_url']);
                if ($oembed) {
                    $data['title'] = $data['title'] ?: $oembed['title'] ?? '';
                    $data['channel_name'] = $oembed['author_name'] ?? null;
                    if (empty($data['thumbnail_url']) && isset($oembed['thumbnail_url'])) {
                        $data['thumbnail_url'] = $oembed['thumbnail_url'];
                    }
                }
            }

            FetVideoNews::create($data);

            return redirect()->route('admin.video-news.index')
                ->with('success', 'Video news created successfully.');
        } catch (\Throwable $e) {
            Log::error('[FetVideoNewsController] Failed to create video', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create video. Please try again.')->withInput();
        }
    }

    public function edit(FetVideoNews $fetVideoNews): View
    {
        $statuses = ContentStatus::cases();

        return view('admin.video-news.edit', compact('fetVideoNews', 'statuses'));
    }

    public function update(UpdateFetVideoNewsRequest $request, FetVideoNews $fetVideoNews): RedirectResponse
    {
        try {
            $data = $request->validated();

            $youtubeId = $this->extractYoutubeId($data['youtube_url'] ?? $fetVideoNews->youtube_url);
            if ($youtubeId) {
                $data['youtube_id'] = $youtubeId;
                $data['thumbnail_url'] = "https://img.youtube.com/vi/{$youtubeId}/hqdefault.jpg";
            }

            $fetVideoNews->update($data);

            return redirect()->route('admin.video-news.index')
                ->with('success', 'Video news updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[FetVideoNewsController] Failed to update video', [
                'error' => $e->getMessage(),
                'video_id' => $fetVideoNews->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update video. Please try again.')->withInput();
        }
    }

    public function destroy(FetVideoNews $fetVideoNews): RedirectResponse
    {
        try {
            $fetVideoNews->delete();

            return redirect()->route('admin.video-news.index')
                ->with('success', 'Video moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[FetVideoNewsController] Failed to delete video', [
                'error' => $e->getMessage(),
                'video_id' => $fetVideoNews->id,
            ]);

            return back()->with('error', 'Failed to delete video. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            $video = FetVideoNews::onlyTrashed()->findOrFail($id);
            $video->restore();

            return redirect()->route('admin.video-news.index', ['trashed' => 1])
                ->with('success', 'Video restored successfully.');
        } catch (\Throwable $e) {
            Log::error('[FetVideoNewsController] Failed to restore video', [
                'error' => $e->getMessage(),
                'video_id' => $id,
            ]);

            return back()->with('error', 'Failed to restore video. Please try again.');
        }
    }

    public function bulkPublish(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, FetVideoNews::class, 'Publish', [
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ], 'admin.video-news.index', 'videos published.');
    }

    public function bulkArchive(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, FetVideoNews::class, 'Archive', [
            'status' => ContentStatus::Archived,
        ], 'admin.video-news.index', 'videos archived.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, FetVideoNews::class, 'admin.video-news.index', 'videos moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, FetVideoNews::class, 'admin.video-news.index', 'videos restored.');
    }

    public function bulkFeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, FetVideoNews::class, 'Feature', [
            'featured' => true,
        ], 'admin.video-news.index', 'videos featured.');
    }

    public function bulkUnfeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, FetVideoNews::class, 'Unfeature', [
            'featured' => false,
        ], 'admin.video-news.index', 'videos unfeatured.');
    }

    protected function extractYoutubeId(string $url): ?string
    {
        preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|v\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches);

        return $matches[1] ?? null;
    }

    protected function fetchOembed(string $url): ?array
    {
        try {
            $response = Http::timeout(5)->get('https://www.youtube.com/oembed', [
                'url' => $url,
                'format' => 'json',
            ]);

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Throwable $e) {
            Log::warning('[FetVideoNewsController] Failed to fetch oEmbed', [
                'url' => $url,
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }
}
