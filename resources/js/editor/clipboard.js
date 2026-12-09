/**
 * FET Editor — Clipboard Handler
 *
 * Handles paste events, sanitizes HTML from external sources (Word, etc.),
 * and manages image paste from clipboard.
 */

import uploadImageFile from './upload.js';

export function createClipboard(editor) {
  let isProcessing = false;

  /**
   * Handle paste event.
   */
  function handlePaste(e) {
    if (isProcessing) return;
    isProcessing = true;

    const clipboardData = e.clipboardData;
    if (!clipboardData) {
      isProcessing = false;
      return;
    }

    const items = Array.from(clipboardData.items);
    const hasHTML = clipboardData.types.includes('text/html');
    const hasFiles = items.some(item => item.kind === 'file');

    if (hasFiles) {
      const imageFiles = items.filter(item => item.type.startsWith('image/'));
      if (imageFiles.length > 0) {
        e.preventDefault();
        handleImagePaste(imageFiles);
        isProcessing = false;
        return;
      }
    }

    if (hasHTML) {
      e.preventDefault();
      const html = clipboardData.getData('text/html');
      const text = clipboardData.getData('text/plain');
      const cleanHTML = sanitizeHTML(html) || text;
      insertAtCursor(cleanHTML);
    } else {
      const text = clipboardData.getData('text/plain');
      if (text) {
        e.preventDefault();
        insertAtCursor(escapeHTML(text));
      }
    }

    isProcessing = false;
    editor.history.push();
  }

  /**
   * Handle pasted images — upload them to the server first.
   */
  async function handleImagePaste(imageFiles) {
    const uploadUrl = editor.config.uploadUrl || '';

    for (const file of imageFiles) {
      try {
        const data = await uploadImageFile(file, uploadUrl);
        const url = data.url || data.path;
        if (!url) continue;

        const img = document.createElement('img');
        img.src = url;
        img.loading = 'lazy';
        img.alt = file.name;

        const range = editor.selection.getRange();
        if (range) {
          range.deleteContents();
          range.insertNode(img);
          const p = document.createElement('p');
          p.innerHTML = '<br>';
          img.parentNode.insertBefore(p, img.nextSibling);
          editor.selection.placeCursorAtStart(p);
        }

        editor.onChange();
      } catch (err) {
        console.error('FET Editor: image paste upload failed', err);
      }
    }
  }

  /**
   * Sanitize pasted HTML - remove unwanted styles, classes, and empty elements.
   */
  function sanitizeHTML(html) {
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');
    const body = doc.body;

    // Remove all style, class, and id attributes
    const all = body.querySelectorAll('*');
    all.forEach(el => {
      el.removeAttribute('style');
      el.removeAttribute('class');
      el.removeAttribute('id');
      el.removeAttribute('lang');
      el.removeAttribute('dir');
      el.removeAttribute('xmlns');
      Array.from(el.attributes).forEach(attr => {
        if (attr.name.startsWith('data-')) {
          el.removeAttribute(attr.name);
        }
      });
    });

    // Remove empty elements (except br, img, hr)
    const emptyEls = body.querySelectorAll(':empty');
    emptyEls.forEach(el => {
      const tag = el.tagName.toLowerCase();
      if (!['br', 'img', 'hr', 'input', 'wbr'].includes(tag)) {
        el.remove();
      }
    });

    // Unwrap <span> (keep content)
    const spans = body.querySelectorAll('span');
    spans.forEach(span => {
      const parent = span.parentNode;
      while (span.firstChild) {
        parent.insertBefore(span.firstChild, span);
      }
      span.remove();
    });

    // Convert <b>, <i> to <strong>, <em>
    body.querySelectorAll('b').forEach(b => {
      const strong = document.createElement('strong');
      strong.innerHTML = b.innerHTML;
      b.parentNode.replaceChild(strong, b);
    });
    body.querySelectorAll('i').forEach(i => {
      const em = document.createElement('em');
      em.innerHTML = i.innerHTML;
      i.parentNode.replaceChild(em, i);
    });

    // Clean Microsoft Word specific
    body.querySelectorAll('[class^="Mso"]').forEach(el => {
      el.removeAttribute('class');
    });

    // Remove font tags
    body.querySelectorAll('font').forEach(el => {
      const parent = el.parentNode;
      while (el.firstChild) {
        parent.insertBefore(el.firstChild, el);
      }
      el.remove();
    });

    // Remove meta tags
    body.querySelectorAll('meta, link, title, style, script').forEach(el => el.remove());

    // Allow only safe tags
    const allowedTags = ['p', 'br', 'strong', 'em', 'u', 's', 'code', 'sub', 'sup', 'mark',
      'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'ul', 'ol', 'li', 'blockquote', 'pre',
      'hr', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'img', 'a', 'figure', 'figcaption'];

    body.querySelectorAll('*').forEach(el => {
      if (!allowedTags.includes(el.tagName.toLowerCase())) {
        const parent = el.parentNode;
        while (el.firstChild) {
          parent.insertBefore(el.firstChild, el);
        }
        el.remove();
      }
    });

    // Ensure images have required attributes
    body.querySelectorAll('img').forEach(img => {
      if (!img.hasAttribute('loading')) img.setAttribute('loading', 'lazy');
      if (!img.hasAttribute('alt')) img.setAttribute('alt', '');
    });

    // Ensure links open in new tab for external
    body.querySelectorAll('a').forEach(a => {
      const href = a.getAttribute('href');
      if (href && !href.startsWith('#') && !href.startsWith('/')) {
        a.setAttribute('target', '_blank');
        a.setAttribute('rel', 'noopener noreferrer');
      }
    });

    return body.innerHTML;
  }

  /**
   * Insert HTML at cursor position.
   */
  function insertAtCursor(html) {
    const range = editor.selection.getRange();
    if (!range) return;

    const temp = document.createElement('div');
    temp.innerHTML = html;

    const fragment = document.createDocumentFragment();
    while (temp.firstChild) {
      fragment.appendChild(temp.firstChild);
    }

    range.deleteContents();
    range.insertNode(fragment);

    // Move cursor to end of inserted content
    const sel = window.getSelection();
    sel.removeAllRanges();
    const newRange = document.createRange();
    newRange.setStartAfter(fragment.lastChild || fragment);
    newRange.collapse(true);
    sel.addRange(newRange);
  }

  /**
   * Escape HTML special characters.
   */
  function escapeHTML(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  /**
   * Start listening for paste events.
   */
  function start() {
    editor.contentEl.addEventListener('paste', handlePaste);
  }

  /**
   * Stop listening.
   */
  function stop() {
    editor.contentEl.removeEventListener('paste', handlePaste);
  }

  /**
   * Destroy.
   */
  function destroy() {
    stop();
    isProcessing = false;
  }

  return { start, stop, destroy, sanitizeHTML };
}

export default createClipboard;
