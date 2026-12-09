/**
 * FET Editor — Autosave
 *
 * Automatically saves editor content to localStorage every N seconds.
 * Restores drafts when the editor is initialized.
 * Warns users before leaving with unsaved changes.
 */

export function createAutosave(editor, options = {}) {
  const prefix = options.prefix || 'fet-editor-draft';
  const interval = options.interval || 5000;
  const storageKey = `${prefix}-${editor.id}`;

  let timer = null;
  let hasUnsavedChanges = false;
  let lastSavedContent = null;
  let beforeUnloadHandler = null;

  /**
   * Save current content to localStorage.
   */
  function save() {
    const title = editor.getTitle();
    const content = editor.getContent();
    const timestamp = Date.now();

    const draft = { title, content, timestamp };
    try {
      localStorage.setItem(storageKey, JSON.stringify(draft));
      lastSavedContent = content;
      hasUnsavedChanges = false;
    } catch (e) {
      console.warn('FET Editor: Autosave failed (storage full?)');
    }
  }

  /**
   * Load draft from localStorage.
   * Returns the draft object or null.
   */
  function load() {
    try {
      const data = localStorage.getItem(storageKey);
      if (!data) return null;
      return JSON.parse(data);
    } catch (e) {
      return null;
    }
  }

  /**
   * Check if there's a draft available.
   */
  function hasDraft() {
    return load() !== null;
  }

  /**
   * Restore draft content into the editor.
   */
  function restore() {
    const draft = load();
    if (!draft) return false;

    if (draft.title) editor.setTitle(draft.title);
    if (draft.content) editor.setContent(draft.content);

    lastSavedContent = draft.content;
    hasUnsavedChanges = false;
    return true;
  }

  /**
   * Discard the saved draft.
   */
  function discard() {
    try {
      localStorage.removeItem(storageKey);
    } catch (e) {}
    hasUnsavedChanges = false;
  }

  /**
   * Mark that there are unsaved changes.
   */
  function markUnsaved() {
    hasUnsavedChanges = true;
  }

  /**
   * Start the autosave timer.
   */
  function start() {
    // Save immediately
    save();

    timer = setInterval(() => {
      const currentContent = editor.getContent();
      if (currentContent !== lastSavedContent) {
        save();
      }
    }, interval);

    // Warn before leaving
    beforeUnloadHandler = (e) => {
      const currentContent = editor.getContent();
      if (currentContent !== lastSavedContent) {
        e.preventDefault();
        e.returnValue = '';
      }
    };

    window.addEventListener('beforeunload', beforeUnloadHandler);
  }

  /**
   * Stop the autosave timer.
   */
  function stop() {
    if (timer) {
      clearInterval(timer);
      timer = null;
    }
    if (beforeUnloadHandler) {
      window.removeEventListener('beforeunload', beforeUnloadHandler);
      beforeUnloadHandler = null;
    }
  }

  /**
   * Save final state and clean up.
   */
  function destroy() {
    save();
    stop();
  }

  return {
    save,
    load,
    hasDraft,
    restore,
    discard,
    markUnsaved,
    start,
    stop,
    destroy,
    get hasUnsavedChanges() { return hasUnsavedChanges; }
  };
}

export default createAutosave;
