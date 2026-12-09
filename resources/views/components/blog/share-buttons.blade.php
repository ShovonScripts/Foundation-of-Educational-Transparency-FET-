@props([
 'title' => '',
 'url' => '',
])

<div
 x-data="{
 shareTitle: @js($title),
 shareUrl: @js($url),
 share() {
 if (navigator.share) {
 navigator.share({ title: this.shareTitle, url: this.shareUrl }).catch(() => {});
 } else {
 navigator.clipboard.writeText(this.shareUrl);
 this.copied = true;
 setTimeout(() => this.copied = false, 2000);
 }
 },
 copied: false,
 }"
 class="flex items-center gap-2"
>
 <button @click="share()"
 class="inline-flex items-center gap-1.5 text-sm font-medium text-text-muted transition-colors hover:text-fet">
 <template x-if="!copied">
 <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
 d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
 </svg>
 </template>
 <template x-if="copied">
 <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
 </svg>
 </template>
 <span x-text="copied ? 'Copied!' : 'Share'"></span>
 </button>
</div>
