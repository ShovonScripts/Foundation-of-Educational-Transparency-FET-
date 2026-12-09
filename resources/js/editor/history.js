/**
 * FET Editor — Custom History (Undo/Redo)
 *
 * Tracks content snapshots for undo/redo.
 * Uses a simple stack-based approach with change detection.
 */

export function createHistory(editor, options = {}) {
  const maxStack = options.maxStack || 100;
  const debounceMs = options.debounceMs || 300;

  const undoStack = [];
  const redoStack = [];
  let lastSnapshot = null;
  let debounceTimer = null;
  let isRestoring = false;

  /**
   * Get the current content state as HTML.
   */
  function snapshot() {
    return editor.getContent();
  }

  /**
   * Push a new state to the undo stack.
   */
  function push() {
    if (isRestoring) return;

    const current = snapshot();
    if (current === lastSnapshot) return;

    undoStack.push(lastSnapshot);
    if (undoStack.length > maxStack) {
      undoStack.shift();
    }

    redoStack.length = 0;
    lastSnapshot = current;

    updateButtons();
  }

  /**
   * Schedule a push with debounce.
   */
  function schedulePush() {
    if (debounceTimer) clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => push(), debounceMs);
  }

  /**
   * Undo last change.
   */
  function undo() {
    if (undoStack.length === 0) return;

    const current = snapshot();
    redoStack.push(current);

    const prev = undoStack.pop();
    isRestoring = true;
    editor.setContent(prev);
    isRestoring = false;
    lastSnapshot = snapshot();

    updateButtons();
  }

  /**
   * Redo last undone change.
   */
  function redo() {
    if (redoStack.length === 0) return;

    const current = snapshot();
    undoStack.push(current);

    const next = redoStack.pop();
    isRestoring = true;
    editor.setContent(next);
    isRestoring = false;
    lastSnapshot = snapshot();

    updateButtons();
  }

  /**
   * Update toolbar undo/redo button states.
   */
  function updateButtons() {
    const toolbar = editor.toolbar;
    if (toolbar) {
      toolbar.setUndoRedoState(undoStack.length > 0, redoStack.length > 0);
    }
  }

  /**
   * Reset the history stacks.
   */
  function reset() {
    undoStack.length = 0;
    redoStack.length = 0;
    lastSnapshot = snapshot();
    updateButtons();
  }

  /**
   * Destroy the history module.
   */
  function destroy() {
    if (debounceTimer) clearTimeout(debounceTimer);
    undoStack.length = 0;
    redoStack.length = 0;
    lastSnapshot = null;
  }

  // Initialize
  lastSnapshot = snapshot();
  updateButtons();

  return {
    push,
    schedulePush,
    undo,
    redo,
    reset,
    destroy,
    get undoAvailable() { return undoStack.length > 0; },
    get redoAvailable() { return redoStack.length > 0; }
  };
}

export default createHistory;
