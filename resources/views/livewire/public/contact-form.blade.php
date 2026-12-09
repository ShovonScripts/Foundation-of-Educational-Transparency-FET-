<div>
    @if ($successMessage)
        <div role="status" class="mb-6 rounded-xl border border-fet/20 bg-fet/5 px-5 py-4 text-sm text-fet-dark">
            {{ $successMessage }}
        </div>
    @endif
    @if ($errorMessage)
        <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            {{ $errorMessage }}
        </div>
    @endif

    <form wire:submit="submit" class="mt-8 space-y-5" aria-label="Contact form">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="contact-name" class="mb-1.5 block text-sm font-medium text-text-primary">
                    Full Name <span class="text-red-600">*</span>
                </label>
                <input
                    id="contact-name"
                    type="text"
                    wire:model="name"
                    required
                    autocomplete="name"
                    placeholder="Your full name"
                    class="w-full rounded-xl border border-border-light bg-white px-4 py-3 text-base text-text-primary placeholder-text-muted transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/15 @error('name') border-red-300 @enderror"
                >
                @error('name')
                    <p role="alert" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="contact-email" class="mb-1.5 block text-sm font-medium text-text-primary">
                    Email Address <span class="text-red-600">*</span>
                </label>
                <input
                    id="contact-email"
                    type="email"
                    wire:model="email"
                    required
                    autocomplete="email"
                    placeholder="you@example.com"
                    class="w-full rounded-xl border border-border-light bg-white px-4 py-3 text-base text-text-primary placeholder-text-muted transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/15 @error('email') border-red-300 @enderror"
                >
                @error('email')
                    <p role="alert" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="contact-subject" class="mb-1.5 block text-sm font-medium text-text-primary">
                Subject <span class="text-red-600">*</span>
            </label>
            <input
                id="contact-subject"
                type="text"
                wire:model="subject"
                required
                placeholder="How can we help?"
                class="w-full rounded-xl border border-border-light bg-white px-4 py-3 text-base text-text-primary placeholder-text-muted transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/15 @error('subject') border-red-300 @enderror"
            >
            @error('subject')
                <p role="alert" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="contact-message" class="mb-1.5 block text-sm font-medium text-text-primary">
                Your Message <span class="text-red-600">*</span>
            </label>
            <textarea
                id="contact-message"
                wire:model="message"
                rows="5"
                required
                placeholder="Write your message here..."
                class="w-full rounded-xl border border-border-light bg-white px-4 py-3 text-base text-text-primary placeholder-text-muted transition-all focus:border-fet focus:outline-none focus:ring-2 focus:ring-fet/15 @error('message') border-red-300 @enderror"
            ></textarea>
            @error('message')
                <p role="alert" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-full bg-fet px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/30 disabled:opacity-60"
        >
            <span wire:loading.remove wire:target="submit" class="inline-flex items-center gap-2">
                Send Message
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
            </span>
            <span wire:loading wire:target="submit" class="inline-flex items-center gap-2">
                <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Sending...
            </span>
        </button>
    </form>
</div>
