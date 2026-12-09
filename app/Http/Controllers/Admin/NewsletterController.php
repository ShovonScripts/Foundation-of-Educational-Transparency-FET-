<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\NewsletterStatus;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Models\NewsletterSubscriber;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewsletterController extends AdminController
{
    public function __construct(
        protected ActivityLogService $activityLog,
    ) {}

    public function index(Request $request): View
    {
        $query = NewsletterSubscriber::query()
            ->select('id', 'email', 'name', 'status', 'subscribed_at', 'unsubscribed_at', 'subscriber_ip', 'created_at');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $subscribers = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.newsletter.index', compact('subscribers'));
    }

    public function show(NewsletterSubscriber $newsletter): View
    {
        return view('admin.newsletter.show', compact('newsletter'));
    }

    public function subscribe(NewsletterSubscriber $newsletter): RedirectResponse
    {
        try {
            if ($newsletter->status !== NewsletterStatus::Subscribed) {
                $newsletter->subscribe();

                $this->activityLog->log(
                    'subscribe',
                    'Newsletter Subscriber',
                    (int) $newsletter->getKey(),
                    "Subscribed {$newsletter->email}",
                );
            }

            return redirect()->route('admin.newsletter.index')
                ->with('success', "{$newsletter->email} has been subscribed.");
        } catch (\Throwable $e) {
            Log::error('[NewsletterController] Failed to subscribe', [
                'error' => $e->getMessage(),
                'subscriber_id' => $newsletter->id,
            ]);

            return back()->with('error', 'Failed to subscribe. Please try again.');
        }
    }

    public function unsubscribe(NewsletterSubscriber $newsletter): RedirectResponse
    {
        try {
            if ($newsletter->status !== NewsletterStatus::Unsubscribed) {
                $newsletter->unsubscribe();

                $this->activityLog->log(
                    'unsubscribe',
                    'Newsletter Subscriber',
                    (int) $newsletter->getKey(),
                    "Unsubscribed {$newsletter->email}",
                );
            }

            return redirect()->route('admin.newsletter.index')
                ->with('success', "{$newsletter->email} has been unsubscribed.");
        } catch (\Throwable $e) {
            Log::error('[NewsletterController] Failed to unsubscribe', [
                'error' => $e->getMessage(),
                'subscriber_id' => $newsletter->id,
            ]);

            return back()->with('error', 'Failed to unsubscribe. Please try again.');
        }
    }

    public function destroy(NewsletterSubscriber $newsletter): RedirectResponse
    {
        try {
            $this->activityLog->log(
                'delete',
                'Newsletter Subscriber',
                (int) $newsletter->getKey(),
                "Deleted subscriber: {$newsletter->email}",
            );

            $newsletter->delete();

            return redirect()->route('admin.newsletter.index')
                ->with('success', 'Subscriber deleted successfully.');
        } catch (\Throwable $e) {
            Log::error('[NewsletterController] Failed to delete subscriber', [
                'error' => $e->getMessage(),
                'subscriber_id' => $newsletter->id,
            ]);

            return back()->with('error', 'Failed to delete subscriber. Please try again.');
        }
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = $this->buildExportQuery($request);

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="newsletter-subscribers-'.now()->format('Y-m-d-His').'.csv"',
        ];

        $callback = function () use ($query) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Email', 'Name', 'Status', 'Subscribed At', 'Unsubscribed At', 'IP Address', 'Created At']);

            $query->chunk(200, function ($subscribers) use ($file) {
                foreach ($subscribers as $subscriber) {
                    fputcsv($file, [
                        $subscriber->email,
                        $subscriber->name,
                        $subscriber->status,
                        $subscriber->subscribed_at?->format('Y-m-d H:i:s'),
                        $subscriber->unsubscribed_at?->format('Y-m-d H:i:s'),
                        $subscriber->subscriber_ip,
                        $subscriber->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportJson(Request $request): StreamedResponse
    {
        $query = $this->buildExportQuery($request);

        $headers = [
            'Content-Type' => 'application/json; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="newsletter-subscribers-'.now()->format('Y-m-d-His').'.json"',
        ];

        $callback = function () use ($query) {
            $file = fopen('php://output', 'w');
            fwrite($file, '[');

            $first = true;
            $query->chunk(200, function ($subscribers) use ($file, &$first) {
                foreach ($subscribers as $subscriber) {
                    if (! $first) {
                        fwrite($file, ',');
                    }
                    $first = false;

                    fwrite($file, json_encode([
                        'email' => $subscriber->email,
                        'name' => $subscriber->name,
                        'status' => $subscriber->status,
                        'subscribed_at' => $subscriber->subscribed_at?->toIso8601String(),
                        'unsubscribed_at' => $subscriber->unsubscribed_at?->toIso8601String(),
                        'ip_address' => $subscriber->subscriber_ip,
                        'created_at' => $subscriber->created_at->toIso8601String(),
                    ], JSON_UNESCAPED_UNICODE));
                }
            });

            fwrite($file, ']');
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function bulkSubscribe(BulkActionRequest $request): RedirectResponse
    {
        $this->authorize('bulkSubscribe', NewsletterSubscriber::class);
        try {
            $ids = $request->input('ids', []);
            $count = NewsletterSubscriber::whereIn('id', $ids)
                ->where('status', NewsletterStatus::Unsubscribed->value)
                ->count();

            NewsletterSubscriber::whereIn('id', $ids)
                ->where('status', NewsletterStatus::Unsubscribed->value)
                ->update([
                    'status' => NewsletterStatus::Subscribed,
                    'subscribed_at' => now(),
                ]);

            if ($count > 0) {
                $this->activityLog->log(
                    'bulk-subscribe',
                    'Newsletter Subscriber',
                    null,
                    "Bulk subscribed {$count} subscribers",
                );
            }

            return redirect()->route('admin.newsletter.index')
                ->with('success', "{$count} subscribers subscribed.");
        } catch (\Throwable $e) {
            Log::error('[NewsletterController] Failed to bulk subscribe', [
                'error' => $e->getMessage(),
                'ids' => $request->input('ids', []),
            ]);

            return back()->with('error', 'Failed to subscribe subscribers. Please try again.');
        }
    }

    public function bulkUnsubscribe(BulkActionRequest $request): RedirectResponse
    {
        $this->authorize('bulkUnsubscribe', NewsletterSubscriber::class);
        try {
            $ids = $request->input('ids', []);
            $count = NewsletterSubscriber::whereIn('id', $ids)
                ->where('status', NewsletterStatus::Subscribed->value)
                ->count();

            NewsletterSubscriber::whereIn('id', $ids)
                ->where('status', NewsletterStatus::Subscribed->value)
                ->update([
                    'status' => NewsletterStatus::Unsubscribed,
                    'unsubscribed_at' => now(),
                ]);

            if ($count > 0) {
                $this->activityLog->log(
                    'bulk-unsubscribe',
                    'Newsletter Subscriber',
                    null,
                    "Bulk unsubscribed {$count} subscribers",
                );
            }

            return redirect()->route('admin.newsletter.index')
                ->with('success', "{$count} subscribers unsubscribed.");
        } catch (\Throwable $e) {
            Log::error('[NewsletterController] Failed to bulk unsubscribe', [
                'error' => $e->getMessage(),
                'ids' => $request->input('ids', []),
            ]);

            return back()->with('error', 'Failed to unsubscribe subscribers. Please try again.');
        }
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        $this->authorize('bulkDelete', NewsletterSubscriber::class);
        try {
            $ids = $request->input('ids', []);
            $count = count($ids);

            NewsletterSubscriber::whereIn('id', $ids)->delete();

            if ($count > 0) {
                $this->activityLog->log(
                    'bulk-delete',
                    'Newsletter Subscriber',
                    null,
                    "Bulk deleted {$count} subscribers",
                );
            }

            return redirect()->route('admin.newsletter.index')
                ->with('success', "{$count} subscribers deleted.");
        } catch (\Throwable $e) {
            Log::error('[NewsletterController] Failed to bulk delete subscribers', [
                'error' => $e->getMessage(),
                'ids' => $request->input('ids', []),
            ]);

            return back()->with('error', 'Failed to delete subscribers. Please try again.');
        }
    }

    protected function buildExportQuery(Request $request)
    {
        $query = NewsletterSubscriber::query()
            ->select('id', 'email', 'name', 'status', 'subscribed_at', 'unsubscribed_at', 'subscriber_ip', 'created_at');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        return $query->orderBy('created_at', 'desc');
    }
}
