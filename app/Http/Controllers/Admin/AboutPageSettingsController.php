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

class AboutPageSettingsController extends AdminController
{
    public function __construct(
        protected SettingsService $settings,
        protected ActivityLogService $activityLog,
    ) {}

    public function about(): View
    {
        $heroImages = $this->getHeroImages();

        return view('admin.pages.about.index', compact('heroImages'));
    }

    public function updateAbout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:500',
            'overview_title' => 'nullable|string|max:255',
            'overview_description' => 'nullable|string|max:5000',
            'mission_title' => 'nullable|string|max:255',
            'mission_description' => 'nullable|string|max:5000',
            'vision_title' => 'nullable|string|max:255',
            'vision_description' => 'nullable|string|max:5000',
            'cta_title' => 'nullable|string|max:255',
            'cta_description' => 'nullable|string|max:500',
        ]);

        $oldSettings = $this->settings->all();

        foreach ($validated as $field => $value) {
            $key = 'about.'.$field;
            $this->settings->set($key, $value);
        }

        $this->logChanges($oldSettings);

        return redirect()->route('admin.pages.about')
            ->with('success', 'About page settings updated successfully.');
    }

    public function uploadSlide(StoreSlideRequest $request): RedirectResponse
    {
        $path = app(MediaService::class)->store($request->file('image'));
        $images = $this->getHeroImages();
        $images[] = $path;
        $this->saveHeroImages($images);

        return redirect()->route('admin.pages.about')
            ->with('success', 'Hero image added successfully.');
    }

    public function uploadOverviewImage(StoreSlideRequest $request): RedirectResponse
    {
        $path = $this->settings->handleImageUpload($request->file('image'), 'about.overview_image');
        $this->settings->set('about.overview_image', $path, type: 'image');

        return redirect()->route('admin.pages.about')
            ->with('success', 'Overview image updated successfully.');
    }

    public function deleteOverviewImage(Request $request): RedirectResponse
    {
        $this->settings->deleteImage('about.overview_image');

        return redirect()->route('admin.pages.about')
            ->with('success', 'Overview image removed successfully.');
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

        return redirect()->route('admin.pages.about')
            ->with('success', 'Hero image removed successfully.');
    }

    public function reorderSlides(ReorderSlidesRequest $request): RedirectResponse
    {
        $this->saveHeroImages($request->input('images'));

        return redirect()->route('admin.pages.about')
            ->with('success', 'Hero images reordered successfully.');
    }

    protected function getHeroImages(): array
    {
        $raw = $this->settings->get('about.hero_images');

        if (empty($raw)) {
            return [];
        }

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);

            return is_array($decoded) ? $decoded : [];
        }

        return is_array($raw) ? $raw : [];
    }

    protected function saveHeroImages(array $images): void
    {
        $this->settings->set('about.hero_images', json_encode(array_values($images)));
    }

    protected function logChanges(array $oldSettings): void
    {
        $newSettings = $this->settings->all();
        $changed = [];

        foreach ($newSettings as $key => $value) {
            $oldValue = $oldSettings[$key] ?? null;

            if (str_starts_with($key, 'about.') && $oldValue !== $value) {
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
