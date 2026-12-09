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

class HomePageSettingsController extends AdminController
{
    public function __construct(
        protected SettingsService $settings,
        protected ActivityLogService $activityLog,
    ) {}

    public function home(): View
    {
        $heroImages = $this->getHeroImages();

        return view('admin.pages.home.index', compact('heroImages'));
    }

    public function updateHome(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'interval' => 'nullable|integer|min:3|max:60',
            'popup_enabled' => 'nullable|boolean',
            'popup_url' => 'nullable|url|max:500',
            'popup_size' => 'nullable|in:wide,natural',
            'popup_delay' => 'nullable|integer|min:0|max:60',
            'popup_auto_close' => 'nullable|integer|min:0|max:120',
            'popup_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:4096',
            'show_hero' => 'nullable|boolean',
            'show_mission' => 'nullable|boolean',
            'show_core_values' => 'nullable|boolean',
            'show_impact' => 'nullable|boolean',
            'show_programs' => 'nullable|boolean',
            'show_events' => 'nullable|boolean',
            'show_pen_articles' => 'nullable|boolean',
            'show_blog' => 'nullable|boolean',
            'show_books' => 'nullable|boolean',
            'show_gallery' => 'nullable|boolean',
            'show_resources' => 'nullable|boolean',
            'show_news_media' => 'nullable|boolean',
            'show_testimonials' => 'nullable|boolean',
            'show_partners' => 'nullable|boolean',
        ]);

        $oldSettings = $this->settings->all();

        if (isset($validated['title'])) {
            $this->settings->set('homepage.hero_title', $validated['title']);
        }
        if (isset($validated['subtitle'])) {
            $this->settings->set('homepage.hero_subtitle', $validated['subtitle']);
        }
        if (isset($validated['interval'])) {
            $this->settings->set('homepage.hero_interval', (string) $validated['interval']);
        }

        $this->saveSectionVisibility($request);

        $this->settings->set('popup.enabled', $request->boolean('popup_enabled'));
        $this->settings->set('popup.url', $validated['popup_url'] ?? '');
        $this->settings->set('popup.size', $validated['popup_size'] ?? 'wide');
        $this->settings->set('popup.delay', (string) ($validated['popup_delay'] ?? 0));
        $this->settings->set('popup.auto_close', (string) ($validated['popup_auto_close'] ?? 10));

        if ($request->hasFile('popup_image')) {
            $this->deletePopupImage();
            $path = app(MediaService::class)->store($request->file('popup_image'));
            $this->settings->set('popup.image', $path, type: 'image');
        } elseif ($request->boolean('popup_remove_image')) {
            $this->deletePopupImage();
            $this->settings->set('popup.image', '', type: 'image');
        }

        $this->logChanges($oldSettings);

        return redirect()->route('admin.pages.home')
            ->with('success', 'Home page settings updated successfully.');
    }

    protected function saveSectionVisibility(Request $request): void
    {
        $sections = [
            'show_hero' => 'homepage.show_hero',
            'show_mission' => 'homepage.show_mission',
            'show_core_values' => 'homepage.show_core_values',
            'show_impact' => 'homepage.show_impact',
            'show_programs' => 'homepage.show_programs',
            'show_events' => 'homepage.show_events',
            'show_pen_articles' => 'homepage.show_pen_articles',
            'show_pen_feed' => 'homepage.show_pen_feed',
            'show_blog' => 'homepage.show_blog',
            'show_books' => 'homepage.show_books',
            'show_gallery' => 'homepage.show_gallery',
            'show_resources' => 'homepage.show_resources',
            'show_news_media' => 'homepage.show_news_media',
            'show_testimonials' => 'homepage.show_testimonials',
            'show_partners' => 'homepage.show_partners',
        ];

        foreach ($sections as $field => $key) {
            if ($request->has($field)) {
                $this->settings->set($key, $request->boolean($field));
            }
        }
    }

    protected function deletePopupImage(): void
    {
        $path = $this->settings->get('popup.image');

        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function uploadSlide(StoreSlideRequest $request): RedirectResponse
    {
        $path = app(MediaService::class)->store($request->file('image'));
        $images = $this->getHeroImages();
        $images[] = $path;
        $this->saveHeroImages($images);

        return redirect()->route('admin.pages.home')
            ->with('success', 'Hero image added successfully.');
    }

    public function deleteSlide(DeleteSlideRequest $request): RedirectResponse
    {
        $path = $request->input('image');
        $images = $this->getHeroImages();

        $filtered = array_values(array_filter($images, fn ($img) => $img !== $path));

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        $this->saveHeroImages($filtered);

        return redirect()->route('admin.pages.home')
            ->with('success', 'Hero image removed successfully.');
    }

    public function reorderSlides(ReorderSlidesRequest $request): RedirectResponse
    {
        $this->saveHeroImages($request->input('images'));

        return redirect()->route('admin.pages.home')
            ->with('success', 'Hero images reordered successfully.');
    }

    protected function getHeroImages(): array
    {
        $raw = $this->settings->get('homepage.hero_images');

        if (empty($raw)) {
            $single = $this->settings->get('homepage.hero_image');

            return $single ? [$single] : [];
        }

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);

            return is_array($decoded) ? $decoded : [];
        }

        return is_array($raw) ? $raw : [];
    }

    protected function saveHeroImages(array $images): void
    {
        $this->settings->set('homepage.hero_images', json_encode(array_values($images)));
    }

    protected function logChanges(array $oldSettings): void
    {
        $newSettings = $this->settings->all();
        $changed = [];

        foreach ($newSettings as $key => $value) {
            $oldValue = $oldSettings[$key] ?? null;

            if (
                (str_starts_with($key, 'homepage.hero_')
                    || str_starts_with($key, 'homepage.show_')
                    || str_starts_with($key, 'popup.'))
                && $oldValue !== $value
            ) {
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
