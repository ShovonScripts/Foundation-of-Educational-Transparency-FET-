@props([
 'media' => null,
 'src' => null,
 'alt' => null,
 'class' => null,
 'width' => null,
 'height' => null,
 'sizes' => null,
 'lazy' => true,
 'fetchpriority' => null,
 'referrerpolicy' => null,
 'srcsetSizes' => ['thumbnail', 'medium', 'large'],
])

@php
$srcset = null;
$webpSrcsetStr = null;
$disk = \Illuminate\Support\Facades\Storage::disk('public');
$sizesConfig = config('image-sizes.sizes', []);

$variantPath = function (string $relative, string $sizeKey, bool $webp) {
 $dir = dirname($relative);
 $base = pathinfo($relative, PATHINFO_FILENAME);
 $ext = strtolower(pathinfo($relative, PATHINFO_EXTENSION));
 $sub = $webp ? "{$sizeKey}_webp" : $sizeKey;
 $name = $webp ? "{$base}.webp" : "{$base}.{$ext}";

 return "{$dir}/{$sub}/{$name}";
};

$variantWidth = function (string $sizeKey, ?int $origW) use ($sizesConfig) {
 $target = $sizesConfig[$sizeKey]['width'] ?? null;
 $crop = $sizesConfig[$sizeKey]['crop'] ?? false;

 if ($crop && $target) {
 return $target;
 }

 if (! $target) {
 return $origW;
 }

 return $origW ? min($target, $origW) : $target;
};

if ($media && ! $src) {
 $src = $media->url;
 $alt ??= $media->alt_text;
 $width ??= $media->width;
 $height ??= $media->height;

 $srcsetParts = [];
 $webpSrcsetParts = [];

 foreach ($srcsetSizes as $size) {
 $standard = $media->variants->firstWhere('size_key', $size);
 if ($standard && $standard->width) {
 $srcsetParts[] = $standard->url.' '.$standard->width.'w';
 }

 $webp = $media->variants->firstWhere('size_key', $size.'_webp');
 if ($webp && $webp->width) {
 $webpSrcsetParts[] = $webp->url.' '.$webp->width.'w';
 }
 }

 $srcset = ! empty($srcsetParts) ? implode(', ', $srcsetParts) : null;
 $webpSrcsetStr = ! empty($webpSrcsetParts) ? implode(', ', $webpSrcsetParts) : null;
} elseif ($src && ! str_starts_with($src, 'data:')) {
 $relative = null;
 $isAbsoluteUrl = preg_match('~^https?://~i', $src) === 1;

 if ($isAbsoluteUrl) {
 $parsed = parse_url($src);
 if (isset($parsed['path']) && str_starts_with($parsed['path'], '/storage/')) {
 $relative = substr($parsed['path'], strlen('/storage/'));
 }
 } else {
 $relative = $src;
 if (str_starts_with($relative, '/storage/')) {
 $relative = substr($relative, strlen('/storage/'));
 }
 }

 if ($relative) {
 $dim = @getimagesize($disk->path($relative));
 $origW = $dim ? $dim[0] : null;
 $width ??= $dim ? $dim[0] : null;
 $height ??= $dim ? $dim[1] : null;

 if (! $isAbsoluteUrl) {
 $src = \Illuminate\Support\Facades\Storage::url($relative);
 }

 $srcsetParts = [];
 $webpSrcsetParts = [];

 foreach ($srcsetSizes as $size) {
 $standard = $variantPath($relative, $size, false);
 if ($disk->exists($standard)) {
 $w = $variantWidth($size, $origW);
 if ($w) {
 $srcsetParts[] = \Illuminate\Support\Facades\Storage::url($standard).' '.$w.'w';
 }
 }

 $webp = $variantPath($relative, $size, true);
 if ($disk->exists($webp)) {
 $w = $variantWidth($size, $origW);
 if ($w) {
 $webpSrcsetParts[] = \Illuminate\Support\Facades\Storage::url($webp).' '.$w.'w';
 }
 }
 }

 $srcset = ! empty($srcsetParts) ? implode(', ', $srcsetParts) : null;
 $webpSrcsetStr = ! empty($webpSrcsetParts) ? implode(', ', $webpSrcsetParts) : null;
 } else {
 $srcset = null;
 $webpSrcsetStr = null;
 }
} else {
 $srcset = null;
 $webpSrcsetStr = null;
}

$sizesAttr = $sizes ?? config('image-sizes.component.sizes_attr');
$loadingAttr = $lazy ? 'lazy' : 'eager';
$decodingAttr = $lazy ? 'async' : 'sync';
@endphp

@if ($webpSrcsetStr)
<picture>
 <source type="image/webp" srcset="{{ $webpSrcsetStr }}"@if($sizesAttr) sizes="{{ $sizesAttr }}"@endif>
 <source srcset="{{ $srcset }}"@if($sizesAttr) sizes="{{ $sizesAttr }}"@endif>
 <img
 src="{{ $src }}"
 alt="{{ $alt ?? config('image-sizes.component.default_alt') }}"
 @if($width) width="{{ $width }}" @endif
 @if($height) height="{{ $height }}" @endif
 @if($class) class="{{ $class }}" @endif
 loading="{{ $loadingAttr }}"
 decoding="{{ $decodingAttr }}"
 @if($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
 @if(!$lazy && !$fetchpriority) fetchpriority="high" @endif
 @if($referrerpolicy) referrerpolicy="{{ $referrerpolicy }}" @endif
 />
</picture>
@elseif ($srcset)
<picture>
 <source srcset="{{ $srcset }}"@if($sizesAttr) sizes="{{ $sizesAttr }}"@endif>
 <img
 src="{{ $src }}"
 alt="{{ $alt ?? config('image-sizes.component.default_alt') }}"
 @if($width) width="{{ $width }}" @endif
 @if($height) height="{{ $height }}" @endif
 @if($class) class="{{ $class }}" @endif
 loading="{{ $loadingAttr }}"
 decoding="{{ $decodingAttr }}"
 @if($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
 @if(!$lazy && !$fetchpriority) fetchpriority="high" @endif
 @if($referrerpolicy) referrerpolicy="{{ $referrerpolicy }}" @endif
 />
</picture>
@else
 <img
 src="{{ $src }}"
 alt="{{ $alt ?? config('image-sizes.component.default_alt') }}"
 @if($width) width="{{ $width }}" @endif
 @if($height) height="{{ $height }}" @endif
 @if($class) class="{{ $class }}" @endif
 loading="{{ $loadingAttr }}"
 decoding="{{ $decodingAttr }}"
 @if($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
 @if(!$lazy && !$fetchpriority) fetchpriority="high" @endif
 @if($referrerpolicy) referrerpolicy="{{ $referrerpolicy }}" @endif
 />
@endif
