# Media Library Guide

## Overview

The media library handles file uploads, image variants, and file management across the application.

## Supported File Types

| Type | Extensions |
|---|---|
| Images | `jpg`, `jpeg`, `png`, `gif`, `webp`, `svg`, `bmp` |
| Documents | `pdf`, `doc`, `docx`, `xls`, `xlsx`, `ppt`, `pptx` |
| Archives | `zip`, `rar`, `7z`, `tar`, `gz` |
| Text | `txt`, `csv`, `json`, `xml` |

**Security:** Executable files (`.php`, `.exe`, `.sh`, `.bat`, `.js`, `.htaccess`) are rejected.

## Image Processing

On upload, images are automatically processed into variants:

| Variant | Size | Format |
|---|---|---|
| `original` | Original dimensions | Original format |
| `large` | 1200px wide | WebP + original |
| `medium` | 640px wide | WebP + original |
| `thumbnail` | 150x150 crop | WebP + original |

## Storage Structure

```
storage/app/public/
├── images/
│   ├── YYYY/MM/
│   │   ├── uuid-original.jpg
│   │   ├── uuid-large.jpg
│   │   ├── uuid-large.webp
│   │   ├── uuid-medium.jpg
│   │   ├── uuid-medium.webp
│   │   ├── uuid-thumbnail.jpg
│   │   └── uuid-thumbnail.webp
├── documents/
│   └── YYYY/MM/
│       └── uuid-document.pdf
```

## Usage in Views

```blade
{{-- Original --}}
<img src="{{ media_url($media) }}" alt="{{ $media->alt_text }}">

{{-- Thumbnail --}}
<img src="{{ $media->thumbnail_url }}" alt="{{ $media->alt_text }}">

{{-- Responsive with srcset --}}
<img src="{{ media_url($media) }}"
     srcset="{{ media_srcset($media) }}"
     sizes="(max-width: 640px) 100vw, (max-width: 1200px) 50vw, 33vw"
     alt="{{ $media->alt_text }}">

{{-- File icon for non-images --}}
<i class="{{ fileIcon($media->extension) }}"></i>
</pre>

## Helper Functions

| Function | Purpose |
|---|---|
| `media_url($media)` | Get the original URL for a media item |
| `media_srcset($media)` | Get responsive srcset string |
| `fileIcon($extension)` | Get CSS class for file type icon |
| `asset_url($path)` | Get full URL for an asset |

## Media Processing

Image processing happens asynchronously via `ProcessImageJob`. The processing status can be checked:

- `pending` — No variants generated yet
- `partial` — Some variants generated
- `complete` — All expected variants generated
- `not_applicable` — Not an image file

## Cleanup

Orphaned media variant files are cleaned up daily by the `app:media-clean-variants` scheduled command.
