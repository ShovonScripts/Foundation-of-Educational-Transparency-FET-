<div>
    @if ($successMessage)
        <div role="status" class="mt-4 rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm text-white backdrop-blur-sm">
            {{ $successMessage }}
        </div>
    @endif
    @if ($errorMessage)
        <div role="alert" class="mt-4 rounded-xl border border-red-300/30 bg-red-500/10 px-5 py-3 text-sm text-red-200 backdrop-blur-sm">
            {{ $errorMessage }}
        </div>
    @endif

    <form wire:submit="subscribe" class="mt-6 flex flex-col gap-3 sm:flex-row">
        <div class="relative flex-1">
            <input
                type="email"
                wire:model="email"
                placeholder="Enter your email"
                required
                autocomplete="email"
                aria-label="Email address"
                class="w-full rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-base text-white placeholder-white/50 backdrop-blur-sm transition-all duration-200 focus:border-white/40 focus:outline-none focus:ring-2 focus:ring-white/20"
            >
            @error('email')
                <p role="alert" class="mt-1.5 text-left text-xs text-red-200">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="btn-white btn-md shrink-0 whitespace-nowrap" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="subscribe">{{ $buttonText }}</span>
            <span wire:loading wire:target="subscribe" class="inline-flex items-center gap-2">
                <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Subscribing...
            </span>
        </button>
    </form>
</div>
