<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\NewsletterStatus;
use App\Models\ActivityLog;
use App\Models\Blog;
use App\Models\Book;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\FetNews;
use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use App\Models\NewsletterSubscriber;
use App\Models\Program;
use App\Models\Resource;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends AdminController
{
    public function index()
    {
        $stats = $this->getStats();
        $chartData = $this->getChartData();
        $recentActivity = $this->getRecentActivity();
        $queueStats = $this->getQueueStats();

        return view('admin.dashboard.index', compact('stats', 'chartData', 'recentActivity', 'queueStats'));
    }

    protected function getStats(): array
    {
        return Cache::remember('dashboard_stats_v2', 300, function () {
            return [
                'blogs' => Blog::count(),
                'events_total' => Event::count(),
                'events_upcoming' => Event::where('start_date', '>=', now())->count(),
                'books' => Book::count(),
                'programs' => Program::count(),
                'news' => FetNews::count(),
                'resources' => Resource::count(),
                'gallery_albums' => GalleryAlbum::count(),
                'gallery_images' => GalleryImage::count(),
                'users' => User::count(),
                'subscribers' => NewsletterSubscriber::where('status', NewsletterStatus::Subscribed->value)->count(),
                'messages' => ContactMessage::count(),
                'messages_unread' => ContactMessage::where('status', 'unread')->count(),
            ];
        });
    }

    protected function getChartData(): array
    {
        return Cache::remember('dashboard_charts_v2', 300, function () {
            $months = collect(range(11, 0))->map(fn ($i) => now()->subMonths($i)->format('Y-m'));
            $monthlyLabels = $months->map(fn ($m) => Carbon::createFromFormat('Y-m', $m)->format('M'));

            $models = [
                ['label' => 'Blogs', 'class' => Blog::class],
                ['label' => 'Events', 'class' => Event::class],
                ['label' => 'Books', 'class' => Book::class],
                ['label' => 'Programs', 'class' => Program::class],
                ['label' => 'News', 'class' => FetNews::class],
                ['label' => 'Resources', 'class' => Resource::class],
                ['label' => 'Gallery Albums', 'class' => GalleryAlbum::class],
            ];

            $monthStart = $months->first().'-01';
            $monthEnd = Carbon::createFromFormat('Y-m', $months->last())->endOfMonth();

            $monthlyData = [];
            $contentDistribution = [];

            foreach ($models as $item) {
                $label = $item['label'];
                $modelClass = $item['class'];

                $dates = $modelClass::query()
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->pluck('created_at');

                $countsByMonth = collect($dates)->countBy(fn ($date) => Carbon::parse($date)->format('Y-m'));

                $data = $months->map(fn ($m) => $countsByMonth->get($m, 0))->toArray();
                $monthlyData[$label] = $data;

                $contentDistribution[$label] = $modelClass::count();
            }

            $trends = $this->getTrends();

            return [
                'monthlyLabels' => $monthlyLabels,
                'monthlyData' => $monthlyData,
                'contentDistribution' => $contentDistribution,
                'trends' => $trends,
            ];
        });
    }

    protected function getTrends(): array
    {
        $lastMonth = now()->subMonth();
        $thisMonth = now();

        $classes = [
            'blogs' => Blog::class,
            'events' => Event::class,
            'books' => Book::class,
            'programs' => Program::class,
            'users' => User::class,
            'messages' => ContactMessage::class,
        ];

        $trends = [];

        foreach ($classes as $key => $modelClass) {
            $previous = $modelClass::query()
                ->whereBetween('created_at', [$lastMonth->startOfMonth(), $lastMonth->endOfMonth()])
                ->count();

            $current = $modelClass::query()
                ->whereBetween('created_at', [$thisMonth->startOfMonth(), $thisMonth->endOfMonth()])
                ->count();
            $change = $previous > 0 ? round((($current - $previous) / $previous) * 100) : ($current > 0 ? 100 : 0);

            $trends[$key] = [
                'previous' => $previous,
                'current' => $current,
                'change' => $change,
                'up' => $change >= 0,
            ];
        }

        return $trends;
    }

    protected function getRecentActivity(): mixed
    {
        return ActivityLog::with('user')
            ->latest()
            ->take(10)
            ->get();
    }

    protected function getQueueStats(): array
    {
        try {
            $pendingJobs = DB::table('jobs')->count();
        } catch (\Throwable $e) {
            Log::warning('Dashboard: failed to count pending jobs: '.$e->getMessage());
            $pendingJobs = 0;
        }

        try {
            $failedJobs = DB::table('failed_jobs')->count();
        } catch (\Throwable $e) {
            Log::warning('Dashboard: failed to count failed jobs: '.$e->getMessage());
            $failedJobs = 0;
        }

        return [
            'pending' => $pendingJobs,
            'failed' => $failedJobs,
            'last_scheduler_run' => cache('scheduler_last_run'),
        ];
    }
}
