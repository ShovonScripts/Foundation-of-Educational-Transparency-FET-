/**
 * FET Editor — Media Library Integration
 *
 * Integrates with the existing FET Media Library.
 * Opens the media picker, selects images, and inserts them into the editor.
 */

export function createMediaIntegration(editor) {
  let pickerModal = null;

  /**
   * Open the image insert modal (upload file or paste URL).
   */
  function openPicker() {
    editor.openModal('image', {
      title: 'Insert Image',
      type: 'image-upload',
      uploadUrl: editor.config.uploadUrl || '',
      onConfirm: insertImage
    });
  }

  /**
   * Insert a selected image into the editor content.
   */
  function insertImage(imageData) {
    const range = editor.savedRange ? editor.savedRange.cloneRange() : editor.selection.getRange();
    if (!range) return;

    const img = document.createElement('img');
    img.src = imageData.url || imageData.path;
    img.alt = imageData.alt || imageData.filename || '';
    img.loading = 'lazy';
    img.width = imageData.width || null;
    img.height = imageData.height || null;

    if (imageData.thumbnails) {
      const srcset = [];
      if (imageData.thumbnails.small) srcset.push(`${imageData.thumbnails.small} 300w`);
      if (imageData.thumbnails.medium) srcset.push(`${imageData.thumbnails.medium} 768w`);
      if (imageData.thumbnails.large) srcset.push(`${imageData.thumbnails.large} 1200w`);
      if (srcset.length > 0) {
        img.setAttribute('srcset', srcset.join(', '));
        img.setAttribute('sizes', '(max-width: 768px) 100vw, 768px');
      }
    }

    // Support WebP
    if (imageData.webp) {
      const picture = document.createElement('picture');
      const source = document.createElement('source');
      source.srcset = imageData.webp;
      source.type = 'image/webp';
      picture.appendChild(source);
      picture.appendChild(img);

      range.deleteContents();
      range.insertNode(picture);
    } else {
      range.deleteContents();
      range.insertNode(img);
    }

    const p = document.createElement('p');
    p.innerHTML = '<br>';
    img.parentNode.insertBefore(p, img.nextSibling);
    editor.selection.placeCursorAtStart(p);

    editor.savedRange = null;
    editor.onChange();
    editor.history.push();
  }

  /**
   * Open video embed modal.
   */
  function openVideoModal() {
    editor.openModal('video', {
      title: 'Embed Video',
      fields: [
        { name: 'url', label: 'Video URL', type: 'text', placeholder: 'https://youtube.com/watch?v=...' },
        { name: 'width', label: 'Width', type: 'number', value: 560 },
        { name: 'height', label: 'Height', type: 'number', value: 315 }
      ],
      onConfirm: (data) => insertVideo(data.url, data.width, data.height)
    });
  }

  /**
   * Insert a video embed (YouTube, Vimeo, etc.).
   */
  function insertVideo(url, width, height) {
    const embedUrl = getVideoEmbedUrl(url);
    if (!embedUrl) return;

    const range = editor.selection.getRange();
    if (!range) return;

    const wrapper = document.createElement('div');
    wrapper.className = 'fet-video-embed';
    wrapper.style.maxWidth = width ? `${width}px` : '100%';

    const iframe = document.createElement('iframe');
    iframe.src = embedUrl;
    iframe.width = width || 560;
    iframe.height = height || 315;
    iframe.allowFullscreen = true;
    iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture');
    wrapper.appendChild(iframe);

    range.deleteContents();
    range.insertNode(wrapper);

    const p = document.createElement('p');
    p.innerHTML = '<br>';
    wrapper.parentNode.insertBefore(p, wrapper.nextSibling);
    editor.selection.placeCursorAtStart(p);

    editor.onChange();
    editor.history.push();
  }

  /**
   * Convert various video URLs to embed URLs.
   */
  function getVideoEmbedUrl(url) {
    const patterns = [
      // YouTube
      { regex: /(?:youtube\.com\/watch\?v=|youtu\.be\/)([\w-]+)/, fn: (m) => `https://www.youtube.com/embed/${m[1]}?rel=0` },
      // YouTube Shorts
      { regex: /youtube\.com\/shorts\/([\w-]+)/, fn: (m) => `https://www.youtube.com/embed/${m[1]}?rel=0` },
      // Vimeo
      { regex: /vimeo\.com\/(\d+)/, fn: (m) => `https://player.vimeo.com/video/${m[1]}` },
      // Facebook
      { regex: /facebook\.com\/.*\/videos\/(\d+)/, fn: (m) => `https://www.facebook.com/plugins/video.php?href=${encodeURIComponent(url)}` },
    ];

    for (const pattern of patterns) {
      const match = url.match(pattern.regex);
      if (match) return pattern.fn(match);
    }

    // If it's already an embed URL or has iframe, use as-is
    if (url.includes('embed') || url.includes('youtube') || url.includes('vimeo')) {
      return url;
    }

    return null;
  }

  /**
   * Destroy.
   */
  function destroy() {
    pickerModal = null;
  }

  return {
    openPicker,
    openVideoModal,
    insertImage,
    insertVideo,
    destroy
  };
}

export default createMediaIntegration;
