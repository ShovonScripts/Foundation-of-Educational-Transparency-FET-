/**
 * FET Editor — Drag & Drop Handler
 *
 * Handles drag and drop of content (images, files) into the editor.
 */

import uploadImageFile from './upload.js';

export function createDragDrop(editor) {
  let dragCounter = 0;

  /**
   * Handle dragover event.
   */
  function handleDragOver(e) {
    e.preventDefault();
    e.stopPropagation();
    editor.container.classList.add('is-dragover');
  }

  /**
   * Handle dragenter event.
   */
  function handleDragEnter(e) {
    e.preventDefault();
    e.stopPropagation();
    dragCounter++;
    editor.container.classList.add('is-dragover');
  }

  /**
   * Handle dragleave event.
   */
  function handleDragLeave(e) {
    e.preventDefault();
    e.stopPropagation();
    dragCounter--;
    if (dragCounter <= 0) {
      dragCounter = 0;
      editor.container.classList.remove('is-dragover');
    }
  }

  /**
   * Handle drop event.
   */
  function handleDrop(e) {
    e.preventDefault();
    e.stopPropagation();
    dragCounter = 0;
    editor.container.classList.remove('is-dragover');

    const files = e.dataTransfer?.files;
    if (!files || files.length === 0) return;

    // Process dropped files
    Array.from(files).forEach(file => {
      if (file.type.startsWith('image/')) {
        handleImageDrop(file);
      }
    });
  }

  /**
   * Handle a dropped image file — upload it to the server first.
   */
  async function handleImageDrop(file) {
    const uploadUrl = editor.config.uploadUrl || '';

    try {
      const data = await uploadImageFile(file, uploadUrl);
      const url = data.url || data.path;
      if (!url) return;

      const img = document.createElement('img');
      img.src = url;
      img.loading = 'lazy';
      img.alt = file.name;

      // Insert at drop position
      const range = editor.selection.getRange();
      if (range) {
        range.deleteContents();
        range.insertNode(img);

        const p = document.createElement('p');
        p.innerHTML = '<br>';
        img.parentNode.insertBefore(p, img.nextSibling);
        editor.selection.placeCursorAtStart(p);
      } else {
        editor.contentEl.appendChild(img);
      }

      editor.onChange();
      editor.history.push();
    } catch (err) {
      console.error('FET Editor: image drop upload failed', err);
    }
  }

  /**
   * Start listening.
   */
  function start() {
    editor.container.addEventListener('dragover', handleDragOver);
    editor.container.addEventListener('dragenter', handleDragEnter);
    editor.container.addEventListener('dragleave', handleDragLeave);
    editor.container.addEventListener('drop', handleDrop);
  }

  /**
   * Stop listening.
   */
  function stop() {
    editor.container.removeEventListener('dragover', handleDragOver);
    editor.container.removeEventListener('dragenter', handleDragEnter);
    editor.container.removeEventListener('dragleave', handleDragLeave);
    editor.container.removeEventListener('drop', handleDrop);
    editor.container.classList.remove('is-dragover');
  }

  /**
   * Destroy.
   */
  function destroy() {
    stop();
  }

  return { start, stop, destroy };
}

export default createDragDrop;
