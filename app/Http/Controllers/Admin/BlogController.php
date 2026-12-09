<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreBlogRequest;
use App\Http\Requests\Admin\UpdateBlogRequest;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = Blog::query()->with(['category', 'author', 'tags']);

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

        if ($categoryId = $request->input('category_id')) {
            $query->where('blog_category_id', $categoryId);
        }

        if ($request->boolean('featured')) {
            $query->where('featured', true);
        }

        if ($authorId = $request->input('author_id')) {
            $query->where('author_id', $authorId);
        }

        if ($fromDate = $request->input('from_date')) {
            $query->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate = $request->input('to_date')) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        if ($tagId = $request->input('tag_id')) {
            $query->whereHas('tags', fn ($q) => $q->where('blog_tags.id', $tagId));
        }

        if ($trashed = $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $sortField = $request->input('sort', 'updated_at');
        $sortDir = $request->input('dir', 'desc');
        $allowedSorts = ['title', 'status', 'featured', 'view_count', 'published_at', 'updated_at', 'created_at'];

        if (in_array($sortField, $allowedSorts, true)) {
            $query->orderBy($sortField, $sortDir === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest('updated_at');
        }

        $posts = $query->paginate(15)->withQueryString();

        $categories = BlogCategory::active()->orderBy('name')->get();
        $tags = BlogTag::active()->orderBy('name')->get();
        $authors = User::orderBy('name')->get(['id', 'name']);

        return view('admin.blog.index', compact('posts', 'categories', 'tags', 'authors'));
    }

    public function create(): View
    {
        $post = new Blog;
        $statuses = ContentStatus::cases();
        $categories = BlogCategory::active()->orderBy('name')->get();
        $tags = BlogTag::active()->orderBy('name')->get(['id', 'name']);

        return view('admin.blog.create', compact('post', 'statuses', 'categories', 'tags'));
    }

    public function store(StoreBlogRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['author_id'] = Auth::id();
            $data['view_count'] = 0;

            $blog = Blog::create(collect($data)->except('tags')->toArray());

            $this->syncTags($blog, $request->input('tags', []));
        } catch (\Throwable $e) {
            Log::error('Failed to create blog post', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create blog post. Please try again.')->withInput();
        }

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post created successfully.');
    }

    public function edit(Blog $blog): View
    {
        $statuses = ContentStatus::cases();
        $categories = BlogCategory::active()->orderBy('name')->get();
        $tags = BlogTag::active()->orderBy('name')->get(['id', 'name']);
        $blog->load('tags');

        return view('admin.blog.edit', compact('blog', 'statuses', 'categories', 'tags'));
    }

    public function update(UpdateBlogRequest $request, Blog $blog): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->boolean('remove_featured_image') && $blog->featured_image) {
                $data['featured_image'] = null;
            }

            if ($request->boolean('remove_og_image') && $blog->og_image) {
                $data['og_image'] = null;
            }

            $blog->update(collect($data)->except(['tags', 'remove_featured_image', 'remove_og_image'])->toArray());

            $this->syncTags($blog, $request->input('tags', []));
        } catch (\Throwable $e) {
            Log::error('Failed to update blog post', [
                'error' => $e->getMessage(),
                'blog_id' => $blog->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update blog post. Please try again.')->withInput();
        }

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post updated successfully.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        try {
            $blog->delete();
        } catch (\Throwable $e) {
            Log::error('Failed to delete blog post', [
                'error' => $e->getMessage(),
                'blog_id' => $blog->id,
            ]);

            return back()->with('error', 'Failed to delete blog post. Please try again.');
        }

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post moved to trash.');
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            $blog = Blog::onlyTrashed()->findOrFail($id);
            $blog->restore();
        } catch (\Throwable $e) {
            Log::error('Failed to restore blog post', [
                'error' => $e->getMessage(),
                'blog_id' => $id,
            ]);

            return back()->with('error', 'Failed to restore blog post. Please try again.');
        }

        return redirect()->route('admin.blog.index', ['trashed' => 1])
            ->with('success', 'Blog post restored successfully.');
    }

    public function preview(Blog $blog): View
    {
        $blog->load(['category', 'tags']);

        return view('admin.blog.preview', compact('blog'));
    }

    public function duplicate(Blog $blog): RedirectResponse
    {
        try {
            $copy = $blog->replicate();
            $copy->title = 'Copy of '.$blog->title;
            $copy->slug = Str::slug($copy->title).'-'.Str::random(4);
            $copy->status = ContentStatus::Draft;
            $copy->author_id = Auth::id();
            $copy->view_count = 0;
            $copy->save();

            foreach ($blog->tags as $tag) {
                $copy->tags()->attach($tag->id);
            }
        } catch (\Throwable $e) {
            Log::error('Failed to duplicate blog post', [
                'error' => $e->getMessage(),
                'blog_id' => $blog->id,
            ]);

            return back()->with('error', 'Failed to duplicate blog post. Please try again.');
        }

        return redirect()->route('admin.blog.edit', $copy)
            ->with('success', 'Blog post duplicated successfully.');
    }

    public function bulkPublish(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Blog::class, 'Publish', [
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ], 'admin.blog.index', 'posts published.');
    }

    public function bulkArchive(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Blog::class, 'Archive', [
            'status' => ContentStatus::Archived,
        ], 'admin.blog.index', 'posts archived.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, Blog::class, 'admin.blog.index', 'posts moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, Blog::class, 'admin.blog.index', 'posts restored.');
    }

    public function bulkFeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Blog::class, 'Feature', [
            'featured' => true,
        ], 'admin.blog.index', 'posts featured.');
    }

    public function bulkUnfeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Blog::class, 'Unfeature', [
            'featured' => false,
        ], 'admin.blog.index', 'posts unfeatured.');
    }

    protected function syncTags(Blog $blog, array $tagNames): void
    {
        $tagIds = [];

        foreach ($tagNames as $name) {
            $name = trim($name);
            if (empty($name)) {
                continue;
            }

            $slug = Str::slug($name);

            if (empty($slug)) {
                continue;
            }

            $tag = BlogTag::withTrashed()->firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'status' => 'active']
            );

            if ($tag->trashed()) {
                $tag->restore();
            }

            $tagIds[] = $tag->id;
        }

        $blog->tags()->sync($tagIds);
    }
}
