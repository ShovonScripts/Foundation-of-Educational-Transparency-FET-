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

class EventsPageSettingsController extends AdminController
{
    public function __construct(
        protected SettingsService $settings,
        protected ActivityLogService $activityLog,
    ) {}

    public function index(): View
    {
        $heroImages = $this->getHeroImages();

        return view('admin.pages.events.index', compact('heroImages'));
    }

    public function update(Request $request): RedirectResponse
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
            $this->settings->set('events.'.$field, $value);
        }

        $this->logChanges($oldSettings);

        return redirect()->route('admin.pages.events')
            ->with('success', 'Events page settings updated successfully.');
    }

    public function uploadSlide(StoreSlideRequest $request): RedirectResponse
    {
        $path = app(MediaService::class)->store($request->file('image'));
        $images = $this->getHeroImages();
        $images[] = $path;
        $this->saveHeroImages($images);

        return redirect()->route('admin.pages.events')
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

        return redirect()->route('admin.pages.events')
            ->with('success', 'Hero image removed successfully.');
    }

    public function reorderSlides(ReorderSlidesRequest $request): RedirectResponse
    {
        $this->saveHeroImages($request->input('images'));

        return redirect()->route('admin.pages.events')
            ->with('success', 'Hero images reordered successfully.');
    }

    protected function getHeroImages(): array
    {
        $raw = $this->settings->get('events.hero_images');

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
        $this->settings->set('events.hero_images', json_encode(array_values($images)));
    }

    protected function logChanges(array $oldSettings): void
    {
        $newSettings = $this->settings->all();
        $changed = [];

        foreach ($newSettings as $key => $value) {
            $oldValue = $oldSettings[$key] ?? null;

            if (str_starts_with($key, 'events.') && $oldValue !== $value) {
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
