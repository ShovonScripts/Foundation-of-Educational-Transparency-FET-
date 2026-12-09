@props([
 'title' => null,
 'description' => null,
 'image' => null,
 'imageWidth' => null,
 'imageHeight' => null,
 'canonical' => null,
 'type' => 'website',
 'publishedTime' => null,
 'modifiedTime' => null,
 'authorName' => null,
 'sectionTags' => null,
 'breadcrumbs' => [],
 'schema' => null,
])

@php
 $siteName = config('fet.name');
 $shortName = config('fet.short_name');
 $siteUrl = config('app.url');
 $defaultDescription = config('fet.description');
 $defaultImage = config('fet.seo.og_image') ? \Illuminate\Support\Facades\Storage::url(config('fet.seo.og_image')) : null;
 $pageTitle = $title ? "{$title} - {$shortName}" : $siteName;
 $pageDescription = $description ?: $defaultDescription;
 $pageImage = $image ?: ($defaultImage ? asset($defaultImage) : null);
 $pageUrl = $canonical ?: url()->current();
 $twitterCard = $pageImage ? 'summary_large_image' : 'summary';

 if ($pageImage && ($imageWidth === null || $imageHeight === null)) {
     $localPath = parse_url($pageImage, PHP_URL_PATH);
     $localFile = $localPath ? public_path(ltrim($localPath, '/')) : null;
     if ($localFile && is_file($localFile)) {
         $dimensions = @getimagesize($localFile);
         if ($dimensions !== false) {
             $imageWidth = $dimensions[0];
             $imageHeight = $dimensions[1];
         }
     }
 }
 $imageWidth = $imageWidth ?: 1200;
 $imageHeight = $imageHeight ?: 630;
@endphp

{{-- Canonical --}}
<link rel="canonical" href="{{ $pageUrl }}">

{{-- Meta Description --}}
<meta name="description" content="{{ $pageDescription }}">

{{-- OpenGraph --}}
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:url" content="{{ $pageUrl }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:site_name" content="{{ $siteName }}">
@if ($pageImage)
<meta property="og:image" content="{{ $pageImage }}">
<meta property="og:image:width" content="{{ $imageWidth }}">
<meta property="og:image:height" content="{{ $imageHeight }}">
@endif

{{-- Twitter Cards --}}
<meta name="twitter:card" content="{{ $twitterCard }}">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">
@if ($pageImage)
<meta name="twitter:image" content="{{ $pageImage }}">
@endif

{{-- Article-specific --}}
@if ($type === 'article' && $publishedTime)
<meta property="article:published_time" content="{{ $publishedTime }}">
<meta property="article:modified_time" content="{{ $modifiedTime ?? $publishedTime }}">
@if ($authorName)
<meta property="article:author" content="{{ $authorName }}">
@endif
@if ($sectionTags)
<meta property="article:section" content="{{ $sectionTags }}">
@endif
@endif

@php
 $json = array_merge(
 [
 '@context' => 'https://schema.org',
 '@type' => $schema['@type'] ?? 'WebPage',
 'name' => $pageTitle,
 'description' => $pageDescription,
 'url' => $pageUrl,
 ],
 $pageImage ? ['image' => $pageImage] : [],
 ($type === 'article' && $publishedTime) ? [
 'datePublished' => $publishedTime,
 'dateModified' => $modifiedTime ?? $publishedTime,
 ...($authorName ? ['author' => ['@type' => 'Person', 'name' => $authorName]] : []),
 ] : [],
 !empty($breadcrumbs) ? [
 'breadcrumb' => [
 '@type' => 'BreadcrumbList',
 'itemListElement' => array_map(fn($crumb, $i) => [
 '@type' => 'ListItem',
 'position' => $i + 1,
 'name' => $crumb['name'],
 'item' => $crumb['url'],
 ], $breadcrumbs, array_keys($breadcrumbs)),
 ],
 ] : [],
 ($schema && isset($schema['additional'])) ? $schema['additional'] : [],
 );
@endphp

{{-- Structured Data --}}
<script type="application/ld+json" nonce="{{ $cspNonce }}">
@json($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
</script>
