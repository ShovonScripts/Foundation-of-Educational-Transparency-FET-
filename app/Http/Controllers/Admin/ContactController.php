<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ContactStatus;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Models\ContactMessage;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ContactController extends AdminController
{
    public function __construct(
        protected ActivityLogService $activityLog,
    ) {}

    public function index(Request $request): View
    {
        $query = ContactMessage::query()->select('id', 'name', 'email', 'phone', 'subject', 'status', 'read_at', 'created_at');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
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

        $messages = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.contacts.index', compact('messages'));
    }

    public function show(ContactMessage $contact): View
    {
        if ($contact->status === ContactStatus::Unread) {
            $contact->markAsRead();
            $contact->refresh();

            $this->activityLog->log(
                'read',
                'Contact Message',
                (int) $contact->getKey(),
                "Read contact message from {$contact->name}",
            );
        }

        return view('admin.contacts.show', compact('contact'));
    }

    public function markAsRead(ContactMessage $contact): RedirectResponse
    {
        try {
            if ($contact->status !== ContactStatus::Read && $contact->status !== ContactStatus::Replied) {
                $contact->markAsRead();

                $this->activityLog->log(
                    'read',
                    'Contact Message',
                    (int) $contact->getKey(),
                    "Marked contact message from {$contact->name} as read",
                );
            }

            return redirect()->route('admin.contacts.index')
                ->with('success', 'Message marked as read.');
        } catch (\Throwable $e) {
            Log::error('[ContactController] Failed to mark message as read', [
                'error' => $e->getMessage(),
                'message_id' => $contact->id,
            ]);

            return back()->with('error', 'Failed to mark message as read. Please try again.');
        }
    }

    public function markAsUnread(ContactMessage $contact): RedirectResponse
    {
        try {
            $contact->update([
                'status' => ContactStatus::Unread,
                'read_at' => null,
            ]);

            $this->activityLog->log(
                'unread',
                'Contact Message',
                (int) $contact->getKey(),
                "Marked contact message from {$contact->name} as unread",
            );

            return redirect()->route('admin.contacts.index')
                ->with('success', 'Message marked as unread.');
        } catch (\Throwable $e) {
            Log::error('[ContactController] Failed to mark message as unread', [
                'error' => $e->getMessage(),
                'message_id' => $contact->id,
            ]);

            return back()->with('error', 'Failed to mark message as unread. Please try again.');
        }
    }

    public function markAsReplied(ContactMessage $contact): RedirectResponse
    {
        try {
            $contact->markAsReplied();

            $this->activityLog->log(
                'replied',
                'Contact Message',
                (int) $contact->getKey(),
                "Marked contact message from {$contact->name} as replied",
            );

            return redirect()->route('admin.contacts.index')
                ->with('success', 'Message marked as replied.');
        } catch (\Throwable $e) {
            Log::error('[ContactController] Failed to mark message as replied', [
                'error' => $e->getMessage(),
                'message_id' => $contact->id,
            ]);

            return back()->with('error', 'Failed to mark message as replied. Please try again.');
        }
    }

    public function destroy(ContactMessage $contact): RedirectResponse
    {
        try {
            $this->activityLog->log(
                'delete',
                'Contact Message',
                (int) $contact->getKey(),
                "Deleted contact message from {$contact->name}",
            );

            $contact->delete();

            return redirect()->route('admin.contacts.index')
                ->with('success', 'Message deleted successfully.');
        } catch (\Throwable $e) {
            Log::error('[ContactController] Failed to delete message', [
                'error' => $e->getMessage(),
                'message_id' => $contact->id,
            ]);

            return back()->with('error', 'Failed to delete message. Please try again.');
        }
    }

    public function bulkMarkRead(BulkActionRequest $request): RedirectResponse
    {
        $this->authorize('bulkMarkRead', ContactMessage::class);
        try {
            $ids = $request->input('ids', []);
            $count = ContactMessage::whereIn('id', $ids)
                ->whereNotIn('status', [ContactStatus::Read->value, ContactStatus::Replied->value])
                ->count();

            ContactMessage::whereIn('id', $ids)->update([
                'status' => ContactStatus::Read,
                'read_at' => now(),
            ]);

            if ($count > 0) {
                $this->activityLog->log(
                    'bulk-read',
                    'Contact Message',
                    null,
                    "Marked {$count} messages as read",
                );
            }

            return redirect()->route('admin.contacts.index')
                ->with('success', "{$count} messages marked as read.");
        } catch (\Throwable $e) {
            Log::error('[ContactController] Failed to bulk mark messages as read', [
                'error' => $e->getMessage(),
                'ids' => $request->input('ids', []),
            ]);

            return back()->with('error', 'Failed to mark messages as read. Please try again.');
        }
    }

    public function bulkMarkUnread(BulkActionRequest $request): RedirectResponse
    {
        $this->authorize('bulkMarkUnread', ContactMessage::class);
        try {
            $ids = $request->input('ids', []);
            $count = count($ids);

            ContactMessage::whereIn('id', $ids)->update([
                'status' => ContactStatus::Unread,
                'read_at' => null,
            ]);

            if ($count > 0) {
                $this->activityLog->log(
                    'bulk-unread',
                    'Contact Message',
                    null,
                    "Marked {$count} messages as unread",
                );
            }

            return redirect()->route('admin.contacts.index')
                ->with('success', "{$count} messages marked as unread.");
        } catch (\Throwable $e) {
            Log::error('[ContactController] Failed to bulk mark messages as unread', [
                'error' => $e->getMessage(),
                'ids' => $request->input('ids', []),
            ]);

            return back()->with('error', 'Failed to mark messages as unread. Please try again.');
        }
    }

    public function bulkMarkReplied(BulkActionRequest $request): RedirectResponse
    {
        $this->authorize('bulkMarkReplied', ContactMessage::class);
        try {
            $ids = $request->input('ids', []);
            $count = count($ids);

            ContactMessage::whereIn('id', $ids)->update([
                'status' => ContactStatus::Replied,
                'replied_at' => now(),
            ]);

            if ($count > 0) {
                $this->activityLog->log(
                    'bulk-replied',
                    'Contact Message',
                    null,
                    "Marked {$count} messages as replied",
                );
            }

            return redirect()->route('admin.contacts.index')
                ->with('success', "{$count} messages marked as replied.");
        } catch (\Throwable $e) {
            Log::error('[ContactController] Failed to bulk mark messages as replied', [
                'error' => $e->getMessage(),
                'ids' => $request->input('ids', []),
            ]);

            return back()->with('error', 'Failed to mark messages as replied. Please try again.');
        }
    }

    public function bulkArchive(BulkActionRequest $request): RedirectResponse
    {
        $this->authorize('bulkArchive', ContactMessage::class);
        try {
            $ids = $request->input('ids', []);
            $count = count($ids);

            ContactMessage::whereIn('id', $ids)->update(['status' => ContactStatus::Archived]);

            if ($count > 0) {
                $this->activityLog->log(
                    'bulk-archive',
                    'Contact Message',
                    null,
                    "Archived {$count} messages",
                );
            }

            return redirect()->route('admin.contacts.index')
                ->with('success', "{$count} messages archived.");
        } catch (\Throwable $e) {
            Log::error('[ContactController] Failed to bulk archive messages', [
                'error' => $e->getMessage(),
                'ids' => $request->input('ids', []),
            ]);

            return back()->with('error', 'Failed to archive messages. Please try again.');
        }
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        $this->authorize('bulkDelete', ContactMessage::class);
        try {
            $ids = $request->input('ids', []);
            $count = count($ids);

            ContactMessage::whereIn('id', $ids)->delete();

            if ($count > 0) {
                $this->activityLog->log(
                    'bulk-delete',
                    'Contact Message',
                    null,
                    "Deleted {$count} messages",
                );
            }

            return redirect()->route('admin.contacts.index')
                ->with('success', "{$count} messages deleted.");
        } catch (\Throwable $e) {
            Log::error('[ContactController] Failed to bulk delete messages', [
                'error' => $e->getMessage(),
                'ids' => $request->input('ids', []),
            ]);

            return back()->with('error', 'Failed to delete messages. Please try again.');
        }
    }
}
