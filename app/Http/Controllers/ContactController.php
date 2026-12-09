<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Jobs\SendContactNotificationJob;
use App\Models\ContactMessage;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::active()->ordered()
            ->select('id', 'question', 'answer', 'category')
            ->get()
            ->groupBy('category');

        return view('pages.contact', compact('faqs'));
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255'],
                'phone' => ['nullable', 'string', 'max:50'],
                'subject' => ['required', 'string', 'max:255'],
                'message' => ['required', 'string'],
            ]);

            $message = ContactMessage::create($validated);

            dispatch(new SendContactNotificationJob($message));

            return back()->with('success', 'Thank you for your message. We will get back to you soon.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('[ContactController] Failed to submit contact form', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to send your message. Please try again.')->withInput();
        }
    }
}
