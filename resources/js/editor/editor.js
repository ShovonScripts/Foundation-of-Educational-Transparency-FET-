/**
 * FET Editor — Main Editor Class
 *
 * Orchestrates all editor modules.
 */

import SelectionUtils from './selection.js';
import Commands from './commands.js';
import { createToolbar } from './toolbar.js';
import { createKeyboard } from './keyboard.js';
import { createHistory } from './history.js';
import { createClipboard } from './clipboard.js';
import { createDragDrop } from './dragdrop.js';
import { createMediaIntegration } from './media.js';
import { createTableManager } from './tables.js';
import { createFullscreen } from './fullscreen.js';
import { createAutosave } from './autosave.js';
import { createWordCounter } from './wordcount.js';
import { createSourceMode } from './html.js';

class Editor {
  constructor(element, config = {}) {
    this.element = element;
    this.config = config;
    this.id = config.id || element.id || `editor-${Date.now()}`;
    this.isDestroyed = false;

    // DOM References
    this.container = element;
    this.toolbarEl = element.querySelector('.fet-toolbar');
    this.floatingToolbarEl = element.querySelector('.fet-floating-toolbar');
    this.titleEl = element.querySelector('.fet-editor-title');
    this.contentEl = element.querySelector('.fet-editor-content');
    this.statsEl = element.querySelector('.fet-editor-stats');
    this.textarea = element.querySelector('.fet-editor-textarea');

    // Modules
    this.selection = SelectionUtils;
    this.commands = Commands;
    this.toolbar = null;
    this.keyboard = null;
    this.history = null;
    this.clipboard = null;
    this.dragdrop = null;
    this.media = null;
    this.tables = null;
    this.fullscreen = null;
    this.autosave = null;
    this.wordCounter = null;
    this.sourceMode = null;

    this.activeModal = null;
    this._listeners = [];

    this.init();
  }

  /**
   * Initialize all modules.
   */
  init() {
    if (!this.contentEl) {
      console.error('FET Editor: Content element not found');
      return;
    }

    this.commands.init(this);

    this.toolbar = createToolbar(this);
    this.history = createHistory(this);
    this.keyboard = createKeyboard(this, this.commands);
    this.clipboard = createClipboard(this);
    this.dragdrop = createDragDrop(this);
    this.media = createMediaIntegration(this);
    this.tables = createTableManager(this);
    this.fullscreen = createFullscreen(this);
    this.autosave = createAutosave(this);
    this.wordCounter = createWordCounter(this);
    this.sourceMode = createSourceMode(this);

    this.bindEvents();
    this.initTitleAutoResize();

    this.keyboard.start();
    this.clipboard.start();
    this.dragdrop.start();
    this.fullscreen.start();
    this.wordCounter.start();

    // Restore draft if available
    if (this.config.restoreDraft !== false && this.autosave.hasDraft()) {
      this.autosave.restore();
    }

    this.autosave.start();

    // Trigger initial change handler for form sync
    this.onChange();

    // Set contenteditable
    this.contentEl.setAttribute('contenteditable', 'true');

    // Dispatch init event
    this.dispatch('init', { editor: this });

    // Expose on window for debugging
    if (window.__fetEditors === undefined) {
      window.__fetEditors = {};
    }
    window.__fetEditors[this.id] = this;
  }

  /**
   * Bind editor events.
   */
  bindEvents() {
    const content = this.contentEl;
    const container = this.container;

    // Focus/blur states
    this._on(content, 'focus', () => {
      container.classList.add('is-focused');
    });

    this._on(content, 'blur', () => {
      // Delay hiding focus state to allow toolbar clicks
      setTimeout(() => {
        if (!container.contains(document.activeElement)) {
          container.classList.remove('is-focused');
        }
      }, 100);
    });

    // Selection change -> update toolbar
    this._on(document, 'selectionchange', () => {
      if (this.isDestroyed) return;
      if (!this.selection.isInEditor(this.contentEl)) return;

      if (this.toolbar) {
        this.toolbar.debouncedShowFloating();
        this.toolbar.updateState();
      }
    });

    // Content change detection
    let changeTimer = null;
    this._on(content, 'input', () => {
      if (changeTimer) cancelAnimationFrame(changeTimer);
      changeTimer = requestAnimationFrame(() => {
        this.onChange();
        this.history.schedulePush();
        this.wordCounter.calculate();
      });
    });

    // Toolbar command clicks
    container.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-fet-command]');
      if (btn) {
        const cmd = btn.getAttribute('data-fet-command');
        const value = btn.getAttribute('data-fet-value');
        if (this.toolbar) {
          this.toolbar.handleCommand(cmd, value);
        }
      }

      // Heading select change
      const select = e.target.closest('[data-fet-command="heading"]');
      if (select && select.tagName === 'SELECT') {
        const value = select.value;
        if (value === 'p') {
          this.commands.setHeading(0);
        } else {
          const level = parseInt(value.replace('h', ''));
          this.commands.setHeading(level);
        }
        this.contentEl.focus();
        this.history.schedulePush();
      }
    });

    // Click outside floating toolbar to hide
    this._on(document, 'mousedown', (e) => {
      if (this.floatingToolbarEl &&
          !this.floatingToolbarEl.contains(e.target) &&
          !this.contentEl.contains(e.target)) {
        this.toolbar.hideFloating();
      }
    });
  }

  /**
   * Auto-resize the title input.
   */
  initTitleAutoResize() {
    if (!this.titleEl) return;

    const resize = () => {
      this.titleEl.style.height = 'auto';
      this.titleEl.style.height = this.titleEl.scrollHeight + 'px';
    };

    this._on(this.titleEl, 'input', resize);
    this._on(this.titleEl, 'change', resize);
    setTimeout(resize, 0);
  }

  // ── Public API ────────────────────────────────────

  /**
   * Get the editor title.
   */
  getTitle() {
    return this.titleEl ? this.titleEl.value : '';
  }

  /**
   * Set the editor title.
   */
  setTitle(value) {
    if (this.titleEl) {
      this.titleEl.value = value;
      this.titleEl.dispatchEvent(new Event('input'));
    }
  }

  /**
   * Get the editor content as HTML.
   */
  getContent() {
    if (this.sourceMode && this.sourceMode.isActive()) {
      return this.sourceMode.getSourceValue() || '';
    }
    return this.contentEl ? this.contentEl.innerHTML : '';
  }

  /**
   * Set the editor content from HTML string.
   */
  setContent(html) {
    if (this.contentEl) {
      this.contentEl.innerHTML = html;
      this.onChange();
      this.wordCounter.calculate();
    }
  }

  /**
   * Get the full document content (title + content).
   */
  getDocument() {
    return {
      title: this.getTitle(),
      content: this.getContent()
    };
  }

  /**
   * Sync the editor content to the hidden textarea.
   */
  syncTextarea() {
    if (this.textarea) {
      this.textarea.value = this.getContent();
    }
  }

  /**
   * Called whenever content changes.
   */
  onChange() {
    this.syncTextarea();
    this.wordCounter.calculate();
    this.dispatch('change', { editor: this, content: this.getContent() });
  }

  /**
   * Toggle source mode.
   */
  toggleSourceMode() {
    if (this.sourceMode) {
      this.sourceMode.toggle();
    }
  }

  /**
   * Open link modal.
   */
  openLinkModal() {
    const existingLink = this.selection.closest('a');
    const currentUrl = existingLink ? existingLink.getAttribute('href') : '';
    const currentText = existingLink ? existingLink.textContent : this.selection.getText();

    this.openModal('link', {
      title: existingLink ? 'Edit Link' : 'Insert Link',
      fields: [
        { name: 'url', label: 'URL', type: 'text', value: currentUrl, placeholder: 'https://' },
        { name: 'text', label: 'Text', type: 'text', value: currentText, placeholder: 'Link text' },
        { name: 'newTab', label: 'Open in new tab', type: 'checkbox', value: existingLink?.getAttribute('target') === '_blank' }
      ],
      onConfirm: (data) => {
        this.commands.insertLink(data.url, data.text, data.newTab);
        this.contentEl.focus();
        this.history.push();
      },
      onRemove: existingLink ? () => {
        this.commands.removeLink();
        this.contentEl.focus();
        this.history.push();
      } : null
    });
  }

  /**
   * Open table insert modal.
   */
  openTableModal() {
    this.openModal('table', {
      title: 'Insert Table',
      type: 'table-grid',
      onConfirm: (data) => {
        this.tables.insert(data.rows, data.cols);
        this.contentEl.focus();
      }
    });
  }

  /**
   * Open notice insert modal.
   */
  openNoticeModal() {
    this.openModal('notice', {
      title: 'Insert Notice',
      type: 'notice-selector',
      onConfirm: (data) => {
        this.commands.insertNotice(data.type);
        this.contentEl.focus();
        this.history.push();
      }
    });
  }

  /**
   * Open a modal dialog.
   */
  openModal(type, config) {
    // Preserve the current selection so insertions still work
    // after the modal takes focus away from the content area.
    const range = this.selection.getRange();
    this.savedRange = range ? range.cloneRange() : null;

    const event = new CustomEvent('fet-editor-open-modal', {
      detail: { editor: this.id, type, config }
    });
    document.dispatchEvent(event);
  }

  /**
   * Close the active modal.
   */
  closeModal() {
    if (this.activeModal && typeof this.activeModal.close === 'function') {
      this.activeModal.close();
    }
    this.activeModal = null;
  }

  /**
   * Dispatch a custom event on the editor container.
   */
  dispatch(name, detail = {}) {
    this.container.dispatchEvent(
      new CustomEvent(`fet-editor:${name}`, { detail, bubbles: true })
    );
  }

  /**
   * Safely add an event listener that can be removed on destroy.
   */
  _on(target, type, handler, options = {}) {
    target.addEventListener(type, handler, options);
    this._listeners.push({ target, type, handler, options });
  }

  /**
   * Focus the editor content area.
   */
  focus() {
    if (this.contentEl) {
      this.contentEl.focus();
    }
  }

  /**
   * Destroy the editor instance, cleaning up all resources.
   */
  destroy() {
    this.isDestroyed = true;

    // Remove all registered listeners
    this._listeners.forEach(({ target, type, handler, options }) => {
      target.removeEventListener(type, handler, options);
    });
    this._listeners = [];

    // Destroy modules
    if (this.keyboard) this.keyboard.destroy();
    if (this.clipboard) this.clipboard.destroy();
    if (this.dragdrop) this.dragdrop.destroy();
    if (this.fullscreen) this.fullscreen.destroy();
    if (this.autosave) this.autosave.destroy();
    if (this.wordCounter) this.wordCounter.destroy();
    if (this.sourceMode) this.sourceMode.destroy();
    if (this.toolbar) this.toolbar.destroy();

    // Remove contenteditable
    if (this.contentEl) {
      this.contentEl.removeAttribute('contenteditable');
    }

    // Clean up global references
    if (window.__fetEditors && window.__fetEditors[this.id]) {
      delete window.__fetEditors[this.id];
    }

    this.dispatch('destroy', { editor: this });
  }
}

// ── Expose globally for Alpine / inline usage ─────────
window.Editor = Editor;

export default Editor;
export { Editor };
