<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreGalleryAlbumRequest;
use App\Http\Requests\Admin\UpdateGalleryAlbumRequest;
use App\Models\GalleryAlbum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GalleryAlbumController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = GalleryAlbum::query()->with('author')->withCount('images');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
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
        $allowedSorts = ['title', 'status', 'featured', 'published_at', 'updated_at', 'created_at'];

        if (in_array($sortField, $allowedSorts, true)) {
            $query->orderBy($sortField, $sortDir === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest('published_at');
        }

        $albums = $query->paginate(15)->withQueryString();

        return view('admin.gallery.index', compact('albums'));
    }

    public function create(): View
    {
        $album = new GalleryAlbum;
        $statuses = ContentStatus::cases();

        return view('admin.gallery.create', compact('album', 'statuses'));
    }

    public function store(StoreGalleryAlbumRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data = $this->resolveImageFields($request, $data, ['cover_image']);
            $data['author_id'] = Auth::id();

            $album = GalleryAlbum::create(collect($data)->except(['gallery_images', 'gallery_captions', 'gallery_alt_texts'])->toArray());

            $this->syncGalleryImages($album, $request->input('gallery_images', []), $request->input('gallery_captions', []), $request->input('gallery_alt_texts', []));

            return redirect()->route('admin.gallery.index')
                ->with('success', 'Gallery album created successfully.');
        } catch (\Throwable $e) {
            Log::error('[GalleryAlbumController] Failed to create album', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create album. Please try again.')->withInput();
        }
    }

    public function edit(GalleryAlbum $galleryAlbum): View
    {
        $statuses = ContentStatus::cases();
        $galleryAlbum->load('images');

        $galleryItems = $galleryAlbum->images->map(fn ($img) => [
            'path' => $img->image_path,
            'thumbnail_url' => Storage::url($img->image_path),
            'caption' => $img->caption,
            'alt_text' => $img->alt_text,
        ])->values();

        return view('admin.gallery.edit', compact('galleryAlbum', 'statuses', 'galleryItems'));
    }

    public function update(UpdateGalleryAlbumRequest $request, GalleryAlbum $galleryAlbum): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data = $this->resolveImageFields($request, $data, ['cover_image'], $galleryAlbum);

            $galleryAlbum->update(collect($data)->except(['gallery_images', 'gallery_captions', 'gallery_alt_texts', 'remove_cover_image'])->toArray());

            $this->syncGalleryImages($galleryAlbum, $request->input('gallery_images', []), $request->input('gallery_captions', []), $request->input('gallery_alt_texts', []));

            return redirect()->route('admin.gallery.index')
                ->with('success', 'Gallery album updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[GalleryAlbumController] Failed to update album', [
                'error' => $e->getMessage(),
                'album_id' => $galleryAlbum->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update album. Please try again.')->withInput();
        }
    }

    public function destroy(GalleryAlbum $galleryAlbum): RedirectResponse
    {
        try {
            $galleryAlbum->delete();

            return redirect()->route('admin.gallery.index')
                ->with('success', 'Gallery album moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[GalleryAlbumController] Failed to delete album', [
                'error' => $e->getMessage(),
                'album_id' => $galleryAlbum->id,
            ]);

            return back()->with('error', 'Failed to delete album. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            $album = GalleryAlbum::onlyTrashed()->findOrFail($id);
            $album->restore();

            return redirect()->route('admin.gallery.index', ['trashed' => 1])
                ->with('success', 'Gallery album restored successfully.');
        } catch (\Throwable $e) {
            Log::error('[GalleryAlbumController] Failed to restore album', [
                'error' => $e->getMessage(),
                'album_id' => $id,
            ]);

            return back()->with('error', 'Failed to restore album. Please try again.');
        }
    }

    public function preview(GalleryAlbum $galleryAlbum): View
    {
        $galleryAlbum->load('images');

        $galleryItems = $galleryAlbum->images->map(fn ($img) => [
            'path' => Storage::url($img->image_path),
            'caption' => $img->caption,
            'alt_text' => $img->alt_text,
        ])->values();

        return view('admin.gallery.preview', compact('galleryAlbum', 'galleryItems'));
    }

    public function duplicate(GalleryAlbum $galleryAlbum): RedirectResponse
    {
        try {
            $galleryAlbum->load('images');

            $copy = $galleryAlbum->replicate();
            $copy->title = 'Copy of '.$galleryAlbum->title;
            $copy->slug = Str::slug($copy->title).'-'.Str::random(4);
            $copy->status = ContentStatus::Draft;
            $copy->author_id = Auth::id();
            $copy->save();

            foreach ($galleryAlbum->images as $image) {
                $copy->images()->create([
                    'image_path' => $image->image_path,
                    'caption' => $image->caption,
                    'alt_text' => $image->alt_text,
                    'sort_order' => $image->sort_order,
                ]);
            }

            return redirect()->route('admin.gallery.edit', $copy)
                ->with('success', 'Gallery album duplicated successfully.');
        } catch (\Throwable $e) {
            Log::error('[GalleryAlbumController] Failed to duplicate album', [
                'error' => $e->getMessage(),
                'original_album_id' => $galleryAlbum->id,
            ]);

            return back()->with('error', 'Failed to duplicate album. Please try again.');
        }
    }

    public function bulkPublish(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, GalleryAlbum::class, 'Publish', [
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ], 'admin.gallery.index', 'albums published.');
    }

    public function bulkArchive(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, GalleryAlbum::class, 'Archive', [
            'status' => ContentStatus::Archived,
        ], 'admin.gallery.index', 'albums archived.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, GalleryAlbum::class, 'admin.gallery.index', 'albums moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, GalleryAlbum::class, 'admin.gallery.index', 'albums restored.');
    }

    public function bulkFeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, GalleryAlbum::class, 'Feature', [
            'featured' => true,
        ], 'admin.gallery.index', 'albums featured.');
    }

    public function bulkUnfeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, GalleryAlbum::class, 'Unfeature', [
            'featured' => false,
        ], 'admin.gallery.index', 'albums unfeatured.');
    }

    protected function syncGalleryImages(GalleryAlbum $album, array $imagePaths, array $captions, array $altTexts): void
    {
        $album->images()->delete();

        foreach ($imagePaths as $index => $path) {
            $path = trim($path);
            if (empty($path)) {
                continue;
            }

            $album->images()->create([
                'image_path' => $path,
                'caption' => $captions[$index] ?? null,
                'alt_text' => $altTexts[$index] ?? null,
                'sort_order' => $index,
            ]);
        }
    }
}
