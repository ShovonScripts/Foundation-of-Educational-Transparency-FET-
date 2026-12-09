/**
 * FET Editor — Toolbar Controller
 *
 * Manages toolbar state, button active states, floating toolbar positioning.
 */

export function createToolbar(editor) {
  const el = editor.toolbarEl;
  const floatingEl = editor.floatingToolbarEl;

  if (!el) return null;

  const buttons = {};
  const groups = {};
  let activeDropdown = null;
  let isFloatingVisible = false;

  // ── Initialization ──────────────────────────────

  /**
   * Find all toolbar buttons and group them by action.
   */
  function init() {
    el.querySelectorAll('[data-fet-command]').forEach(btn => {
      const cmd = btn.getAttribute('data-fet-command');
      if (!buttons[cmd]) buttons[cmd] = [];
      buttons[cmd].push(btn);
    });

    el.querySelectorAll('[data-fet-group]').forEach(group => {
      const name = group.getAttribute('data-fet-group');
      groups[name] = group;
    });

    if (floatingEl) {
      floatingEl.querySelectorAll('[data-fet-command]').forEach(btn => {
        const cmd = btn.getAttribute('data-fet-command');
        if (!buttons[cmd]) buttons[cmd] = [];
        buttons[cmd].push(btn);
      });
    }
  }

  // ── Button State Management ─────────────────────

  /**
   * Set a button as active/inactive.
   */
  function setActive(command, isActive) {
    const btns = buttons[command];
    if (!btns) return;
    btns.forEach(btn => {
      btn.classList.toggle('is-active', isActive);
    });
  }

  /**
   * Set undo/redo button states.
   */
  function setUndoRedoState(canUndo, canRedo) {
    setDisabled('undo', !canUndo);
    setDisabled('redo', !canRedo);
  }

  /**
   * Enable/disable a button.
   */
  function setDisabled(command, isDisabled) {
    const btns = buttons[command];
    if (!btns) return;
    btns.forEach(btn => {
      btn.disabled = isDisabled;
    });
  }

  /**
   * Update toolbar state based on current selection.
   */
  function updateState() {
    if (!editor.commands) return;

    const blockType = editor.commands.getCurrentBlockType();
    const isBold = isFormatActive('strong');
    const isItalic = isFormatActive('em');
    const isUnderline = isFormatActive('u');
    const isStrike = isFormatActive('s');
    const isCode = isFormatActive('code');
    const isSub = isFormatActive('sub');
    const isSup = isFormatActive('sup');
    const isMark = isFormatActive('mark');
    const isInBulletList = editor.selection.isInList('ul');
    const isInOrderedList = editor.selection.isInList('ol');
    const isInChecklist = !!editor.selection.closest('ul[data-checklist]');
    const isBlockquote = blockType === 'blockquote';
    const isCodeBlock = blockType === 'pre';
    const isCallout = !!editor.selection.closest('.fet-callout');
    const currentAlign = editor.commands.getAlignment();
    const hasLink = !!editor.selection.closest('a');

    // Heading select
    const headingSelect = el.querySelector('[data-fet-command="heading"]');
    if (headingSelect) {
      const headingMatch = blockType.match(/h(\d)/);
      headingSelect.value = headingMatch ? blockType : 'p';
    }

    // Inline formatting
    setActive('bold', isBold);
    setActive('italic', isItalic);
    setActive('underline', isUnderline);
    setActive('strike', isStrike);
    setActive('code', isCode);
    setActive('subscript', isSub);
    setActive('superscript', isSup);
    setActive('highlight', isMark);

    // Lists
    setActive('bulletList', isInBulletList && !isInChecklist);
    setActive('orderedList', isInOrderedList);
    setActive('checklist', isInChecklist);

    // Blocks
    setActive('blockquote', isBlockquote);
    setActive('codeBlock', isCodeBlock);
    setActive('callout', isCallout);

    // Alignment
    setActive('alignLeft', currentAlign === 'left');
    setActive('alignCenter', currentAlign === 'center');
    setActive('alignRight', currentAlign === 'right');
    setActive('alignJustify', currentAlign === 'justify');

    // Link
    setActive('link', hasLink);

    // Indent/Outdent
    setDisabled('indent', !editor.selection.isInList());
    setDisabled('outdent', !editor.selection.isInList());
  }

  /**
   * Check if a given inline format is active at the cursor.
   */
  function isFormatActive(tag) {
    const range = editor.selection.getRange();
    if (!range) return false;

    let node = range.commonAncestorContainer;
    if (node.nodeType === Node.TEXT_NODE) node = node.parentNode;

    if (node.closest && node.closest(tag)) return true;

    // Check parent
    if (node.tagName && node.tagName.toLowerCase() === tag.toLowerCase()) return true;

    return false;
  }

  // ── Floating Toolbar ─────────────────────────────

  /**
   * Show the floating toolbar at the selection position.
   */
  function showFloating() {
    if (!floatingEl) return;
    const range = editor.selection.getRange();
    if (!range || range.collapsed) {
      hideFloating();
      return;
    }

    const rect = range.getBoundingClientRect();
    if (!rect || rect.width === 0) {
      hideFloating();
      return;
    }

    const toolbarWidth = floatingEl.offsetWidth || 200;
    let left = rect.left + rect.width / 2 - toolbarWidth / 2;
    let top = rect.top - floatingEl.offsetHeight - 8;

    // Keep within viewport
    if (left < 12) left = 12;
    if (left + toolbarWidth > window.innerWidth - 12) {
      left = window.innerWidth - toolbarWidth - 12;
    }
    if (top < 12) {
      top = rect.bottom + 8;
    }

    floatingEl.style.left = `${left}px`;
    floatingEl.style.top = `${top}px`;
    floatingEl.classList.add('is-visible');
    isFloatingVisible = true;

    updateState();
  }

  /**
   * Hide the floating toolbar.
   */
  function hideFloating() {
    if (!floatingEl) return;
    floatingEl.classList.remove('is-visible');
    isFloatingVisible = false;
  }

  /**
   * Debounced floating toolbar show.
   */
  let floatTimer = null;

  function debouncedShowFloating() {
    if (floatTimer) cancelAnimationFrame(floatTimer);
    floatTimer = requestAnimationFrame(() => showFloating());
  }

  // ── Dropdowns ────────────────────────────────────

  /**
   * Toggle a dropdown menu.
   */
  function toggleDropdown(dropdownEl, btnEl) {
    if (activeDropdown && activeDropdown !== dropdownEl) {
      closeDropdown(activeDropdown);
    }

    const isOpen = dropdownEl.classList.contains('is-open');
    if (isOpen) {
      closeDropdown(dropdownEl);
    } else {
      openDropdown(dropdownEl, btnEl);
    }
  }

  function openDropdown(dropdownEl, btnEl) {
    const rect = btnEl.getBoundingClientRect();
    dropdownEl.style.top = '100%';
    dropdownEl.style.left = '0';
    dropdownEl.classList.add('is-open');
    dropdownEl.style.display = 'block';
    activeDropdown = dropdownEl;
  }

  function closeDropdown(dropdownEl) {
    dropdownEl.classList.remove('is-open');
    dropdownEl.style.display = 'none';
    if (activeDropdown === dropdownEl) {
      activeDropdown = null;
    }
  }

  function closeAllDropdowns() {
    if (activeDropdown) {
      closeDropdown(activeDropdown);
    }
  }

  // ── Event Handlers ───────────────────────────────

  /**
   * Handle toolbar button click.
   */
  function handleCommand(cmd, value) {
    const cmdMap = {
      'bold': () => editor.commands.bold(),
      'italic': () => editor.commands.italic(),
      'underline': () => editor.commands.underline(),
      'strike': () => editor.commands.strike(),
      'code': () => editor.commands.code(),
      'subscript': () => editor.commands.subscript(),
      'superscript': () => editor.commands.superscript(),
      'highlight': () => editor.commands.highlight(),
      'bulletList': () => editor.commands.bulletList(),
      'orderedList': () => editor.commands.orderedList(),
      'checklist': () => editor.commands.checklist(),
      'indent': () => editor.commands.indent(),
      'outdent': () => editor.commands.outdent(),
      'blockquote': () => editor.commands.blockquote(),
      'callout': () => editor.commands.callout(),
      'codeBlock': () => editor.commands.codeBlock(),
      'horizontalRule': () => editor.commands.horizontalRule(),
      'alignLeft': () => editor.commands.setAlignment('left'),
      'alignCenter': () => editor.commands.setAlignment('center'),
      'alignRight': () => editor.commands.setAlignment('right'),
      'alignJustify': () => editor.commands.setAlignment('justify'),
      'undo': () => editor.history.undo(),
      'redo': () => editor.history.redo(),
      'fullscreen': () => editor.fullscreen.toggle(),
      'sourceMode': () => editor.toggleSourceMode(),
 'link': () => editor.openLinkModal(),
 'removeLink': () => editor.commands.removeLink(),
 'table': () => editor.openTableModal(),
      'notice': () => editor.openNoticeModal(),
      'clearFormatting': () => editor.commands.clearFormatting(),
    };

    const handler = cmdMap[cmd];
    if (handler) {
      handler();
      editor.contentEl.focus();
      editor.history.schedulePush();
    }
  }

  // ── Lifecycle ─────────────────────────────────────

  function destroy() {
    if (floatTimer) cancelAnimationFrame(floatTimer);
    hideFloating();
    closeAllDropdowns();
  }

  init();

  return {
    el,
    buttons,
    setActive,
    setDisabled,
    setUndoRedoState,
    updateState,
    showFloating,
    hideFloating,
    debouncedShowFloating,
    toggleDropdown,
    closeAllDropdowns,
    handleCommand,
    isFloatingVisible,
    destroy
  };
}

export default createToolbar;
