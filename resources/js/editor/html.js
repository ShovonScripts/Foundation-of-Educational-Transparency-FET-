/**
 * FET Editor — HTML Source Mode
 *
 * Switches between visual (WYSIWYG) and HTML source editing.
 */

export function createSourceMode(editor) {
  let isSourceMode = false;
  let sourceTextarea = null;
  let sourceWrapper = null;

  /**
   * Toggle between visual and source mode.
   */
  function toggle() {
    if (isSourceMode) {
      switchToVisual();
    } else {
      switchToSource();
    }
  }

  /**
   * Switch to HTML source mode.
   */
  function switchToSource() {
    const content = editor.getContent();

    // Create source textarea
    sourceWrapper = document.createElement('div');
    sourceWrapper.className = 'fet-editor-source-wrapper';
    sourceWrapper.style.cssText = 'padding: 1rem 2rem; flex: 1; display: flex;';

    sourceTextarea = document.createElement('textarea');
    sourceTextarea.className = 'fet-editor-source-textarea';
    sourceTextarea.value = formatHTML(content);
    sourceTextarea.style.cssText = `
      width: 100%;
      height: 100%;
      min-height: 400px;
      padding: 1rem;
      border: 1px solid var(--editor-border, #E5E7EB);
      border-radius: 0.5rem;
      background: var(--editor-code-bg, #F3F4F6);
      color: var(--editor-code-text, #1F2937);
      font-family: 'JetBrains Mono', ui-monospace, monospace;
      font-size: 0.875rem;
      line-height: 1.7;
      resize: vertical;
      outline: none;
      tab-size: 2;
    `;

    sourceTextarea.addEventListener('keydown', (e) => {
      if (e.key === 'Tab') {
        e.preventDefault();
        const start = sourceTextarea.selectionStart;
        sourceTextarea.value = sourceTextarea.value.substring(0, start) + '  ' + sourceTextarea.value.substring(sourceTextarea.selectionEnd);
        sourceTextarea.selectionStart = sourceTextarea.selectionEnd = start + 2;
      }
    });

    sourceWrapper.appendChild(sourceTextarea);

    // Hide content area, show source
    editor.contentEl.style.display = 'none';
    editor.container.insertBefore(sourceWrapper, editor.contentEl.nextSibling);

    isSourceMode = true;
    editor.contentEl.setAttribute('contenteditable', 'false');

    // Update toolbar
    if (editor.toolbar) {
      editor.toolbar.setActive('sourceMode', true);
    }

    sourceTextarea.focus();
  }

  /**
   * Switch back to visual mode.
   */
  function switchToVisual() {
    if (!sourceWrapper || !sourceTextarea) return;

    const html = sourceTextarea.value;
    editor.setContent(html);

    sourceWrapper.remove();
    sourceTextarea = null;
    sourceWrapper = null;

    editor.contentEl.style.display = '';
    editor.contentEl.setAttribute('contenteditable', 'true');

    isSourceMode = false;

    if (editor.toolbar) {
      editor.toolbar.setActive('sourceMode', false);
    }

    editor.contentEl.focus();
    editor.onChange();
  }

  /**
   * Format HTML for readability.
   */
  function formatHTML(html) {
    // Simple formatting: add newlines after block tags
    return html
      .replace(/>\s*</g, '>\n<')
      .replace(/\n{3,}/g, '\n\n')
      .trim();
  }

  /**
   * Get current source textarea value.
   */
  function getSourceValue() {
    return sourceTextarea ? sourceTextarea.value : null;
  }

  /**
   * Check if currently in source mode.
   */
  function isActive() {
    return isSourceMode;
  }

  /**
   * Destroy.
   */
  function destroy() {
    if (isSourceMode) {
      switchToVisual();
    }
    sourceTextarea = null;
    sourceWrapper = null;
  }

  return {
    toggle,
    switchToVisual,
    switchToSource,
    getSourceValue,
    isActive,
    destroy
  };
}

export default createSourceMode;
