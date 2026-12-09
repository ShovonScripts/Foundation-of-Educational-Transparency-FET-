<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\DeleteSlideRequest;
use App\Http\Requests\Admin\ReorderSlidesRequest;
use App\Http\Requests\Admin\StoreSlideRequest;
use App\Services\ActivityLogService;
use App\Services\MediaService;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MediaPageSettingsController extends AdminController
{
    protected array $pages = [
        'blog' => ['label' => 'Blog', 'path' => 'settings/blog/hero'],
        'news' => ['label' => 'News', 'path' => 'settings/news/hero'],
        'gallery' => ['label' => 'Gallery', 'path' => 'settings/gallery/hero'],
        'resources' => ['label' => 'Resources', 'path' => 'settings/resources/hero'],
    ];

    public function __construct(
        protected SettingsService $settings,
        protected ActivityLogService $activityLog,
    ) {}

    public function blog(): View
    {
        return $this->pageView('blog');
    }

    public function news(): View
    {
        return $this->pageView('news');
    }

    public function gallery(): View
    {
        return $this->pageView('gallery');
    }

    public function resources(): View
    {
        return $this->pageView('resources');
    }

    public function updateBlog(Request $request): RedirectResponse
    {
        return $this->updatePage('blog', $request);
    }

    public function updateNews(Request $request): RedirectResponse
    {
        return $this->updatePage('news', $request);
    }

    public function updateGallery(Request $request): RedirectResponse
    {
        return $this->updatePage('gallery', $request);
    }

    public function updateResources(Request $request): RedirectResponse
    {
        return $this->updatePage('resources', $request);
    }

    public function uploadBlogSlide(StoreSlideRequest $request): RedirectResponse
    {
        return $this->uploadSlide('blog', $request);
    }

    public function uploadNewsSlide(StoreSlideRequest $request): RedirectResponse
    {
        return $this->uploadSlide('news', $request);
    }

    public function uploadGallerySlide(StoreSlideRequest $request): RedirectResponse
    {
        return $this->uploadSlide('gallery', $request);
    }

    public function uploadResourcesSlide(StoreSlideRequest $request): RedirectResponse
    {
        return $this->uploadSlide('resources', $request);
    }

    public function deleteBlogSlide(DeleteSlideRequest $request): RedirectResponse
    {
        return $this->deleteSlide('blog', $request);
    }

    public function deleteNewsSlide(DeleteSlideRequest $request): RedirectResponse
    {
        return $this->deleteSlide('news', $request);
    }

    public function deleteGallerySlide(DeleteSlideRequest $request): RedirectResponse
    {
        return $this->deleteSlide('gallery', $request);
    }

    public function deleteResourcesSlide(DeleteSlideRequest $request): RedirectResponse
    {
        return $this->deleteSlide('resources', $request);
    }

    public function reorderBlogSlides(ReorderSlidesRequest $request): RedirectResponse
    {
        return $this->reorderSlides('blog', $request);
    }

    public function reorderNewsSlides(ReorderSlidesRequest $request): RedirectResponse
    {
        return $this->reorderSlides('news', $request);
    }

    public function reorderGallerySlides(ReorderSlidesRequest $request): RedirectResponse
    {
        return $this->reorderSlides('gallery', $request);
    }

    public function reorderResourcesSlides(ReorderSlidesRequest $request): RedirectResponse
    {
        return $this->reorderSlides('resources', $request);
    }

    protected function pageView(string $page): View
    {
        $config = $this->pages[$page];
        $heroImages = $this->getHeroImages($page);

        return view('admin.pages.media.'.$page, [
            'page' => $page,
            'label' => $config['label'],
            'heroImages' => $heroImages,
        ]);
    }

    protected function updatePage(string $page, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:500',
            'section_title' => 'nullable|string|max:255',
            'section_subtitle' => 'nullable|string|max:500',
            'per_page' => 'nullable|integer|min:3|max:60',
        ]);

        $oldSettings = $this->settings->all();

        foreach ($validated as $field => $value) {
            $this->settings->set($page.'.'.$field, $value);
        }

        $this->logChanges($page, $oldSettings);

        return redirect()->route('admin.pages.media.'.$page)
            ->with('success', $this->pages[$page]['label'].' page settings updated successfully.');
    }

    protected function uploadSlide(string $page, StoreSlideRequest $request): RedirectResponse
    {
        $path = app(MediaService::class)->store($request->file('image'));
        $images = $this->getHeroImages($page);
        $images[] = $path;
        $this->saveHeroImages($page, $images);

        return redirect()->route('admin.pages.media.'.$page)
            ->with('success', 'Hero image added successfully.');
    }

    protected function deleteSlide(string $page, DeleteSlideRequest $request): RedirectResponse
    {
        $path = $request->input('image');
        $images = $this->getHeroImages($page);

        $filtered = array_values(array_filter($images, fn ($img) => $img !== $path));

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        $this->saveHeroImages($page, $filtered);

        return redirect()->route('admin.pages.media.'.$page)
            ->with('success', 'Hero image removed successfully.');
    }

    protected function reorderSlides(string $page, ReorderSlidesRequest $request): RedirectResponse
    {
        $this->saveHeroImages($page, $request->input('images'));

        return redirect()->route('admin.pages.media.'.$page)
            ->with('success', 'Hero images reordered successfully.');
    }

    protected function getHeroImages(string $page): array
    {
        $raw = $this->settings->get($page.'.hero_images');

        if (empty($raw)) {
            return [];
        }

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);

            return is_array($decoded) ? $decoded : [];
        }

        return is_array($raw) ? $raw : [];
    }

    protected function saveHeroImages(string $page, array $images): void
    {
        $this->settings->set($page.'.hero_images', json_encode(array_values($images)));
    }

    protected function logChanges(string $page, array $oldSettings): void
    {
        $newSettings = $this->settings->all();
        $changed = [];

        foreach ($newSettings as $key => $value) {
            $oldValue = $oldSettings[$key] ?? null;

            if (str_starts_with($key, $page.'.') && $oldValue !== $value) {
                $changed[$key] = ['old' => $oldValue, 'new' => $value];
            }
        }

        if (! empty($changed)) {
            $this->activityLog->logSettingsUpdate([
                'old' => array_map(fn ($c) => $c['old'], $changed),
                'new' => array_map(fn ($c) => $c['new'], $changed),
            ]);
        }
    }
}
