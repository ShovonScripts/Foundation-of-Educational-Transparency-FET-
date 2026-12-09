<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreFetNewsRequest;
use App\Http\Requests\Admin\UpdateFetNewsRequest;
use App\Models\FetNews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FetNewsController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = FetNews::query()->with('author');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('news_source', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($request->boolean('featured')) {
            $query->where('featured', true);
        }

        if ($newsSource = $request->input('news_source')) {
            $query->where('news_source', $newsSource);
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

        $news = $query->paginate(15)->withQueryString();
        $newspapers = FetNews::select('news_source')->distinct()->whereNotNull('news_source')->orderBy('news_source')->pluck('news_source');

        return view('admin.news.index', compact('news', 'newspapers'));
    }

    public function create(): View
    {
        $newsItem = new FetNews;
        $statuses = ContentStatus::cases();

        return view('admin.news.create', compact('newsItem', 'statuses'));
    }

    public function store(StoreFetNewsRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['author_id'] = Auth::id();
            $data['view_count'] = 0;

            FetNews::create($data);

            return redirect()->route('admin.news.index')
                ->with('success', 'News article created successfully.');
        } catch (\Throwable $e) {
            Log::error('[FetNewsController] Failed to create news article', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create news article. Please try again.')->withInput();
        }
    }

    public function edit(FetNews $fetNews): View
    {
        $statuses = ContentStatus::cases();

        return view('admin.news.edit', compact('fetNews', 'statuses'));
    }

    public function update(UpdateFetNewsRequest $request, FetNews $fetNews): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->boolean('remove_featured_image') && $fetNews->featured_image) {
                $data['featured_image'] = null;
            }

            if ($request->boolean('remove_og_image') && $fetNews->og_image) {
                $data['og_image'] = null;
            }

            $fetNews->update(collect($data)->except(['remove_featured_image', 'remove_og_image'])->toArray());

            return redirect()->route('admin.news.index')
                ->with('success', 'News article updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[FetNewsController] Failed to update news article', [
                'error' => $e->getMessage(),
                'news_id' => $fetNews->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update news article. Please try again.')->withInput();
        }
    }

    public function destroy(FetNews $fetNews): RedirectResponse
    {
        try {
            $fetNews->delete();

            return redirect()->route('admin.news.index')
                ->with('success', 'News article moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[FetNewsController] Failed to delete news article', [
                'error' => $e->getMessage(),
                'news_id' => $fetNews->id,
            ]);

            return back()->with('error', 'Failed to delete news article. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            $newsItem = FetNews::onlyTrashed()->findOrFail($id);
            $newsItem->restore();

            return redirect()->route('admin.news.index', ['trashed' => 1])
                ->with('success', 'News article restored successfully.');
        } catch (\Throwable $e) {
            Log::error('[FetNewsController] Failed to restore news article', [
                'error' => $e->getMessage(),
                'news_id' => $id,
            ]);

            return back()->with('error', 'Failed to restore news article. Please try again.');
        }
    }

    public function preview(FetNews $fetNews): View
    {
        return view('admin.news.preview', compact('fetNews'));
    }

    public function duplicate(FetNews $fetNews): RedirectResponse
    {
        try {
            $copy = $fetNews->replicate();
            $copy->title = 'Copy of '.$fetNews->title;
            $copy->slug = Str::slug($copy->title).'-'.Str::random(4);
            $copy->status = ContentStatus::Draft;
            $copy->author_id = Auth::id();
            $copy->view_count = 0;
            $copy->save();

            return redirect()->route('admin.news.edit', $copy)
                ->with('success', 'News article duplicated successfully.');
        } catch (\Throwable $e) {
            Log::error('[FetNewsController] Failed to duplicate news article', [
                'error' => $e->getMessage(),
                'original_news_id' => $fetNews->id,
            ]);

            return back()->with('error', 'Failed to duplicate news article. Please try again.');
        }
    }

    public function bulkPublish(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, FetNews::class, 'Publish', [
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ], 'admin.news.index', 'articles published.');
    }

    public function bulkArchive(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, FetNews::class, 'Archive', [
            'status' => ContentStatus::Archived,
        ], 'admin.news.index', 'articles archived.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, FetNews::class, 'admin.news.index', 'articles moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, FetNews::class, 'admin.news.index', 'articles restored.');
    }

    public function bulkFeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, FetNews::class, 'Feature', [
            'featured' => true,
        ], 'admin.news.index', 'articles featured.');
    }

    public function bulkUnfeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, FetNews::class, 'Unfeature', [
            'featured' => false,
        ], 'admin.news.index', 'articles unfeatured.');
    }
}
