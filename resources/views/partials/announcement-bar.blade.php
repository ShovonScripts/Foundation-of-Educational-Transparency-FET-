@if(($announcements ?? collect())->isNotEmpty())
<div class="relative flex items-center overflow-hidden border-b border-fet/15 bg-white shadow-sm" x-data>
    <div
        class="flex w-max items-center py-2 text-sm font-semibold text-fet-dark"
        style="animation: ticker-scroll 30s linear infinite; animation-play-state: running;"
        x-on:mouseenter="$el.style.animationPlayState='paused'"
        x-on:mouseleave="$el.style.animationPlayState='running'"
    >
        @foreach($announcements->merge($announcements) as $announcement)
            <div class="flex flex-shrink-0 items-center gap-12 pr-12">
                @if($announcement->link)
                    <a href="{{ $announcement->link }}" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-fet hover:underline decoration-fet underline-offset-4">
                        {{ $announcement->content }}
                    </a>
                @else
                    <span>{{ $announcement->content }}</span>
                @endif
                <span class="h-1.5 w-1.5 flex-shrink-0 rounded-full bg-fet/50"></span>
            </div>
        @endforeach
    </div>

    <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-16 bg-gradient-to-l from-white to-transparent"></div>
</div>

<style>
@keyframes ticker-scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
</style>
@endif
