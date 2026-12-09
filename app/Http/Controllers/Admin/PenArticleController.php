<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StorePenArticleRequest;
use App\Http\Requests\Admin\UpdatePenArticleRequest;
use App\Models\PenArticle;
use App\Models\PenCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PenArticleController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = PenArticle::query()->with(['category', 'author']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($categoryId = $request->input('pen_category_id')) {
            $query->where('pen_category_id', $categoryId);
        }

        if ($request->boolean('featured')) {
            $query->where('featured', true);
        }

        if ($authorId = $request->input('author_id')) {
            $query->where('author_id', $authorId);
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

        $articles = $query->paginate(15)->withQueryString();

        $categories = PenCategory::active()->orderBy('name')->get();
        $authors = User::orderBy('name')->get(['id', 'name']);

        return view('admin.pen.index', compact('articles', 'categories', 'authors'));
    }

    public function create(): View
    {
        $article = new PenArticle;
        $statuses = ContentStatus::cases();
        $categories = PenCategory::active()->orderBy('name')->get();

        return view('admin.pen.create', compact('article', 'statuses', 'categories'));
    }

    public function store(StorePenArticleRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['author_id'] = Auth::id();
            $data['view_count'] = 0;

            PenArticle::create($data);

            return redirect()->route('admin.pen.index')
                ->with('success', 'Article created successfully.');
        } catch (\Throwable $e) {
            Log::error('[PenArticleController] Failed to create article', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create article. Please try again.')->withInput();
        }
    }

    public function edit(PenArticle $penArticle): View
    {
        $statuses = ContentStatus::cases();
        $categories = PenCategory::active()->orderBy('name')->get();

        return view('admin.pen.edit', compact('penArticle', 'statuses', 'categories'));
    }

    public function update(UpdatePenArticleRequest $request, PenArticle $penArticle): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->boolean('remove_featured_image') && $penArticle->featured_image) {
                $data['featured_image'] = null;
            }

            if ($request->boolean('remove_og_image') && $penArticle->og_image) {
                $data['og_image'] = null;
            }

            $penArticle->update(collect($data)->except(['remove_featured_image', 'remove_og_image'])->toArray());

            return redirect()->route('admin.pen.index')
                ->with('success', 'Article updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[PenArticleController] Failed to update article', [
                'error' => $e->getMessage(),
                'article_id' => $penArticle->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update article. Please try again.')->withInput();
        }
    }

    public function destroy(PenArticle $penArticle): RedirectResponse
    {
        try {
            $penArticle->delete();

            return redirect()->route('admin.pen.index')
                ->with('success', 'Article moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[PenArticleController] Failed to delete article', [
                'error' => $e->getMessage(),
                'article_id' => $penArticle->id,
            ]);

            return back()->with('error', 'Failed to delete article. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            $article = PenArticle::onlyTrashed()->findOrFail($id);
            $article->restore();

            return redirect()->route('admin.pen.index', ['trashed' => 1])
                ->with('success', 'Article restored successfully.');
        } catch (\Throwable $e) {
            Log::error('[PenArticleController] Failed to restore article', [
                'error' => $e->getMessage(),
                'article_id' => $id,
            ]);

            return back()->with('error', 'Failed to restore article. Please try again.');
        }
    }

    public function preview(PenArticle $penArticle): View
    {
        $penArticle->load('category');

        return view('admin.pen.preview', compact('penArticle'));
    }

    public function duplicate(PenArticle $penArticle): RedirectResponse
    {
        try {
            $copy = $penArticle->replicate();
            $copy->title = 'Copy of '.$penArticle->title;
            $copy->slug = Str::slug($copy->title).'-'.Str::random(4);
            $copy->status = ContentStatus::Draft;
            $copy->author_id = Auth::id();
            $copy->view_count = 0;
            $copy->save();

            return redirect()->route('admin.pen.edit', $copy)
                ->with('success', 'Article duplicated successfully.');
        } catch (\Throwable $e) {
            Log::error('[PenArticleController] Failed to duplicate article', [
                'error' => $e->getMessage(),
                'original_article_id' => $penArticle->id,
            ]);

            return back()->with('error', 'Failed to duplicate article. Please try again.');
        }
    }

    public function bulkPublish(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, PenArticle::class, 'Publish', [
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ], 'admin.pen.index', 'articles published.');
    }

    public function bulkArchive(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, PenArticle::class, 'Archive', [
            'status' => ContentStatus::Archived,
        ], 'admin.pen.index', 'articles archived.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, PenArticle::class, 'admin.pen.index', 'articles moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, PenArticle::class, 'admin.pen.index', 'articles restored.');
    }

    public function bulkFeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, PenArticle::class, 'Feature', [
            'featured' => true,
        ], 'admin.pen.index', 'articles featured.');
    }

    public function bulkUnfeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, PenArticle::class, 'Unfeature', [
            'featured' => false,
        ], 'admin.pen.index', 'articles unfeatured.');
    }
}
