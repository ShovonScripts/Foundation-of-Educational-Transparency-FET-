/**
 * FET Editor — Keyboard Shortcuts
 *
 * Handles all keyboard shortcuts and key bindings.
 */

export function createKeyboard(editor, commands) {
  const handler = {};

  const shortcuts = new Map();

  /**
   * Register a keyboard shortcut.
   */
  function register(shortcut, callback) {
    shortcuts.set(normalize(shortcut), callback);
  }

  /**
   * Normalize a shortcut string to a consistent format.
   */
  function normalize(shortcut) {
    return shortcut
      .toLowerCase()
      .replace(/command/i, 'ctrl')
      .replace(/\+/g, '+')
      .split('+')
      .map(s => s.trim())
      .sort()
      .join('+');
  }

  /**
   * Get the normalized key combination from a keyboard event.
   */
  function getKeyCombo(e) {
    const parts = [];
    if (e.ctrlKey || e.metaKey) parts.push('ctrl');
    if (e.shiftKey) parts.push('shift');
    if (e.altKey) parts.push('alt');

    const key = e.key?.toLowerCase();
    if (key === 'control' || key === 'shift' || key === 'alt' || key === 'meta') {
      // Modifier-only press, skip
    } else if (key === ' ') {
      parts.push('space');
    } else {
      parts.push(key);
    }

    return parts.sort().join('+');
  }

  /**
   * Handle a keyboard event.
   * Returns true if the event was handled.
   */
  function handleKeydown(e) {
    const combo = getKeyCombo(e);

    if (shortcuts.has(combo)) {
      e.preventDefault();
      e.stopPropagation();
      shortcuts.get(combo)(e);
      return true;
    }

    return handleDefault(e);
  }

  /**
   * Handle default browser key behaviors and special keys.
   */
  function handleDefault(e) {
    const key = e.key;

    if (key === 'Enter') {
      return handleEnter(e);
    }

    if (key === 'Backspace') {
      return handleBackspace(e);
    }

    if (key === 'Delete') {
      return handleDelete(e);
    }

    if (key === 'Tab') {
      return handleTab(e);
    }

    if (key === 'Escape') {
      return handleEscape(e);
    }

    return false;
  }

  /**
   * Handle Enter key - for lists, blocks, etc.
   */
  function handleEnter(e) {
    const block = editor.selection.getBlockNode();
    if (!block) return false;

    const tag = block.tagName.toLowerCase();

    // Inside list item
    if (tag === 'li') {
      if (block.textContent.trim() === '') {
        e.preventDefault();
        editor.commands.outdent();
        return true;
      }
      return false;
    }

    // Inside heading - create new paragraph
    if (['h1', 'h2', 'h3', 'h4', 'h5', 'h6'].includes(tag)) {
      if (block.textContent.trim() === '') {
        e.preventDefault();
        const p = document.createElement('p');
        p.innerHTML = '<br>';
        block.parentNode.replaceChild(p, block);
        editor.selection.placeCursorAtStart(p);
        return true;
      }
      return false;
    }

    return false;
  }

  /**
   * Handle Backspace - for empty blocks, etc.
   */
  function handleBackspace(e) {
    const range = editor.selection.getRange();
    if (!range) return false;

    if (!range.collapsed) return false;

    const block = editor.selection.getBlockNode();
    if (!block) return false;

    const tag = block.tagName.toLowerCase();
    const isAtStart = range.startOffset === 0;

    if (isAtStart && tag !== 'p' && tag !== 'div') {
      const prev = block.previousElementSibling;
      if (!prev && ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote'].includes(tag)) {
        e.preventDefault();
        const p = document.createElement('p');
        p.innerHTML = '<br>';
        block.parentNode.replaceChild(p, block);
        editor.selection.placeCursorAtStart(p);
        return true;
      }
    }

    return false;
  }

  /**
   * Handle Delete key.
   */
  function handleDelete(e) {
    return false;
  }

  /**
   * Handle Tab key - indent/outdent lists.
   */
  function handleTab(e) {
    if (editor.selection.isInList()) {
      e.preventDefault();
      if (e.shiftKey) {
        commands.outdent();
      } else {
        commands.indent();
      }
      return true;
    }
    return false;
  }

  /**
   * Handle Escape key - close modals, etc.
   */
  function handleEscape(e) {
    if (editor.isFullscreen) {
      editor.fullscreen.exit();
      return true;
    }
    if (editor.activeModal) {
      editor.activeModal.close();
      return true;
    }
    return false;
  }

  /**
   * Set up default shortcuts.
   */
  function setupDefaults() {
    register('ctrl+b', () => commands.bold());
    register('ctrl+i', () => commands.italic());
    register('ctrl+u', () => commands.underline());
    register('ctrl+shift+7', () => commands.bulletList());
    register('ctrl+shift+8', () => commands.orderedList());
    register('ctrl+k', () => editor.openLinkModal());
    register('ctrl+/', () => editor.toggleSourceMode());
    register('ctrl+z', () => editor.history.undo());
    register('ctrl+shift+z', () => editor.history.redo());
    register('ctrl+y', () => editor.history.redo());
  }

  /**
   * Start listening for keyboard events.
   */
  function start() {
    editor.container.addEventListener('keydown', handleKeydown);
  }

  /**
   * Stop listening for keyboard events.
   */
  function stop() {
    editor.container.removeEventListener('keydown', handleKeydown);
  }

  /**
   * Destroy the keyboard module.
   */
  function destroy() {
    stop();
    shortcuts.clear();
  }

  setupDefaults();

  return {
    register,
    handleKeydown,
    start,
    stop,
    destroy
  };
}

export default createKeyboard;
