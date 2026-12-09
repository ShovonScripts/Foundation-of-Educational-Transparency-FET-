@php
$enabled = (bool) config('fet.popup.enabled', false);
$image = config('fet.popup.image');
$link = config('fet.popup.url');
$size = config('fet.popup.size', 'wide');
$delay = (int) config('fet.popup.delay', 0);
$autoClose = (int) config('fet.popup.auto_close', 10);

$imageUrl = null;
if ($image) {
    $imageUrl = str_starts_with($image, 'http') ? $image : Storage::url($image);
}
@endphp

@if ($enabled && $imageUrl)
<div
    x-data="{
        show: false,
        init() {
            setTimeout(() => {
                this.show = true;
                document.body.classList.add('overflow-hidden');
                this.$nextTick(() => this.$refs.closeBtn?.focus());
                this.scheduleAutoClose();
            }, @js($delay) * 1000);
        },
        scheduleAutoClose() {
            const seconds = @js($autoClose);
            if (seconds > 0) {
                setTimeout(() => this.close(), seconds * 1000);
            }
        },
        close() {
            this.show = false;
            document.body.classList.remove('overflow-hidden');
        },
    }"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @keydown.escape.window="close()"
    class="fixed inset-0 z-[9998] flex items-center justify-center p-4 sm:p-6"
    style="display: none;"
    role="dialog"
    aria-modal="true"
    aria-label="Advertisement"
>
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="close()"></div>

    <div
        class="relative {{ $size === 'natural' ? 'w-auto max-w-[min(94vw,900px)]' : 'w-full max-w-xl sm:max-w-3xl' }}"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-5 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-5 scale-95"
    >
        {{-- Close button --}}
        <button
            x-ref="closeBtn"
            type="button"
            @click="close()"
            aria-label="Close advertisement"
            class="absolute -right-2.5 -top-2.5 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white text-gray-600 shadow-lg ring-1 ring-gray-900/10 transition-all duration-200 hover:scale-110 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-fet/70"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        {{-- Image --}}
        <div class="relative overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-black/5">
            @if($link)
            <a href="{{ $link }}" target="_blank" rel="noopener noreferrer" class="block">
            @endif
                <img
                    src="{{ $imageUrl }}"
                    alt="Advertisement"
                    class="{{ $size === 'natural' ? 'block h-auto max-h-[85vh] w-auto' : 'aspect-video w-full object-cover' }}"
                >
            @if($link)
            </a>
            @endif

            {{-- Ad label --}}
            <div class="pointer-events-none absolute left-3 top-3 rounded-full bg-black/45 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/90 backdrop-blur-sm">
                Ad
            </div>
        </div>
    </div>
</div>
@endif
