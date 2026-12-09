/**
 * FET Editor — Formatting Commands
 *
 * All text and block formatting commands. Replaces execCommand where possible.
 */

import SelectionUtils from './selection.js';

const Sel = SelectionUtils;

export const Commands = {
  /**
   * Initialize commands on an editor instance.
   */
  init(editor) {
    this.editor = editor;
    this.contentEl = editor.contentEl;
  },

  /**
   * Get the current block type at cursor.
   */
  getCurrentBlockType() {
    return Sel.getBlockType();
  },

  // ── INLINE FORMATTING ─────────────────────────────

  /**
   * Toggle bold formatting.
   */
  bold() {
    this._toggleInline('strong');
  },

  /**
   * Toggle italic formatting.
   */
  italic() {
    this._toggleInline('em');
  },

  /**
   * Toggle underline formatting.
   */
  underline() {
    this._toggleInline('u');
  },

  /**
   * Toggle strikethrough formatting.
   */
  strike() {
    this._toggleInline('s');
  },

  /**
   * Toggle inline code formatting.
   */
  code() {
    this._toggleInline('code');
  },

  /**
   * Toggle subscript formatting.
   */
  subscript() {
    if (this._isActiveElement('sup')) {
      this._unwrapFormat();
    }
    this._toggleInline('sub');
  },

  /**
   * Toggle superscript formatting.
   */
  superscript() {
    if (this._isActiveElement('sub')) {
      this._unwrapFormat();
    }
    this._toggleInline('sup');
  },

  /**
   * Toggle highlight (mark) formatting.
   */
  highlight() {
    this._toggleInline('mark');
  },

  /**
   * Set text color.
   */
  setTextColor(color) {
    const range = Sel.getRange();
    if (!range || range.collapsed) return;

    const span = document.createElement('span');
    span.setAttribute('data-color', color);
    span.style.color = color;

    try {
      range.surroundContents(span);
    } catch (e) {
      const fragment = range.extractContents();
      span.appendChild(fragment);
      range.insertNode(span);
    }

    this._notifyChange();
  },

  /**
   * Set background (highlight) color.
   */
  setBackgroundColor(color) {
    const range = Sel.getRange();
    if (!range || range.collapsed) return;

    const span = document.createElement('span');
    span.setAttribute('data-bg-color', color);
    span.style.backgroundColor = color;

    try {
      range.surroundContents(span);
    } catch (e) {
      const fragment = range.extractContents();
      span.appendChild(fragment);
      range.insertNode(span);
    }

    this._notifyChange();
  },

  /**
   * Remove all formatting from selection.
   */
  clearFormatting() {
    const range = Sel.getRange();
    if (!range || range.collapsed) return;

    const fragment = range.extractContents();
    const plainText = this._stripFormatting(fragment);
    range.deleteContents();
    range.insertNode(plainText);

    this._notifyChange();
  },

  // ── HEADINGS ──────────────────────────────────────

  /**
   * Set heading level (1-6) or paragraph (0).
   */
  setHeading(level) {
    const block = Sel.getBlockNode();
    if (!block) return;

    const tag = level === 0 ? 'p' : `h${level}`;

    if (block.tagName.toLowerCase() === tag) {
      this._toggleHeading(block, 'p');
    } else {
      this._toggleHeading(block, tag);
    }

    this._notifyChange();
  },

  // ── LISTS ──────────────────────────────────────────

  /**
   * Toggle bullet list.
   */
  bulletList() {
    this._toggleList('ul');
  },

  /**
   * Toggle numbered list.
   */
  orderedList() {
    this._toggleList('ol');
  },

  /**
   * Toggle checklist.
   */
  checklist() {
    const item = Sel.getListItem();
    if (item && item.closest('ul[data-checklist]')) {
      this._unlist();
    } else {
      this._wrapInList('ul', { 'data-checklist': '' });
    }
    this._notifyChange();
  },

  /**
   * Indent list item.
   */
  indent() {
    const item = Sel.getListItem();
    if (!item) return;
    const parent = item.parentNode;
    const prev = item.previousElementSibling;
    if (!prev) return;

    const childList = prev.querySelector('ul, ol');
    if (childList) {
      childList.appendChild(item);
    } else {
      const newList = document.createElement(parent.tagName);
      newList.appendChild(item);
      prev.appendChild(newList);
    }

    this._notifyChange();
  },

  /**
   * Outdent list item.
   */
  outdent() {
    const item = Sel.getListItem();
    if (!item) return;
    const parentList = item.parentNode;
    const grandparent = parentList.parentNode;

    if (grandparent && grandparent.tagName === 'LI') {
      const next = item.nextElementSibling;
      const gpList = grandparent.parentNode;

      if (next) {
        const newList = document.createElement(parentList.tagName);
        while (next) {
          newList.appendChild(next);
        }
        gpList.insertBefore(newList, grandparent.nextSibling);
      }

      gpList.insertBefore(item, grandparent.nextSibling);

      if (parentList.children.length === 0) {
        parentList.remove();
      }
    }

    this._notifyChange();
  },

  // ── BLOCKS ─────────────────────────────────────────

  /**
   * Toggle blockquote.
   */
  blockquote() {
    const block = Sel.getBlockNode();
    if (!block) return;

    if (block.tagName === 'BLOCKQUOTE') {
      this._unwrapBlock(block);
    } else {
      const bq = document.createElement('blockquote');
      block.parentNode.insertBefore(bq, block);
      bq.appendChild(block);
    }

    this._notifyChange();
  },

  /**
   * Toggle callout block.
   */
  callout() {
    const block = Sel.getBlockNode();
    if (!block) return;

    if (block.classList.contains('fet-callout')) {
      this._unwrapBlock(block);
    } else {
      const wrapper = document.createElement('div');
      wrapper.className = 'fet-callout';
      wrapper.innerHTML = `
        <span class="fet-callout-icon" contenteditable="false">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 16v-4"/>
            <path d="M12 8h.01"/>
            <circle cx="12" cy="12" r="10"/>
          </svg>
        </span>
        <div class="fet-callout-content" contenteditable="true"></div>`;

      const content = wrapper.querySelector('.fet-callout-content');
      block.parentNode.insertBefore(wrapper, block);
      content.appendChild(block);
    }

    this._notifyChange();
  },

  /**
   * Toggle code block.
   */
  codeBlock() {
    const block = Sel.getBlockNode();
    if (!block) return;

    const editor = this.contentEl;

    if (block.tagName === 'PRE') {
      const p = document.createElement('p');
      p.innerHTML = block.querySelector('code')?.innerHTML || block.innerHTML;
      block.parentNode.replaceChild(p, block);
    } else {
      const pre = document.createElement('pre');
      const code = document.createElement('code');
      code.textContent = block.textContent;
      pre.appendChild(code);
      block.parentNode.replaceChild(pre, block);
    }

    this._notifyChange();
  },

  /**
   * Insert horizontal rule.
   */
  horizontalRule() {
    const hr = document.createElement('hr');
    const range = Sel.getRange();
    if (range) {
      range.deleteContents();
      range.insertNode(hr);

      const p = document.createElement('p');
      p.innerHTML = '<br>';
      hr.parentNode.insertBefore(p, hr.nextSibling);
      Sel.placeCursorAtStart(p);
    }

    this._notifyChange();
  },

  /**
   * Insert notice box.
   */
  insertNotice(type) {
    const icons = {
      info: '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
      warning: '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
      success: '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
      error: '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>'
    };

    const labels = {
      info: 'Info',
      warning: 'Warning',
      success: 'Success',
      error: 'Error'
    };

    const range = Sel.getRange();
    const div = document.createElement('div');
    div.className = `fet-notice ${type}`;
    div.innerHTML = `
      <div class="fet-notice-title">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${icons[type]}</svg>
        ${labels[type]}
      </div>
      <p contenteditable="true"><br></p>`;

    if (range) {
      range.deleteContents();
      range.insertNode(div);
      Sel.placeCursorAtStart(div.querySelector('p'));
    }

    this._notifyChange();
  },

  // ── ALIGNMENT ──────────────────────────────────────

  /**
   * Set text alignment on block.
   */
  setAlignment(align) {
    const block = Sel.getBlockNode();
    if (!block) return;

    if (align === 'left') {
      block.removeAttribute('data-align');
    } else {
      block.setAttribute('data-align', align);
    }

    this._notifyChange();
  },

  /**
   * Get current alignment of block.
   */
  getAlignment() {
    const block = Sel.getBlockNode();
    if (!block) return 'left';
    return block.getAttribute('data-align') || 'left';
  },

  // ── LINKS ──────────────────────────────────────────

  /**
   * Insert or edit a link.
   */
  insertLink(url, text, newTab = false) {
    const range = this._getRange();
    if (!range) return;

    const existingLink = Sel.closest('a');
    if (existingLink) {
      existingLink.setAttribute('href', url);
      if (newTab) {
        existingLink.setAttribute('target', '_blank');
        existingLink.setAttribute('rel', 'noopener noreferrer');
      } else {
        existingLink.removeAttribute('target');
        existingLink.removeAttribute('rel');
      }
      if (text) existingLink.textContent = text;
      this._notifyChange();
      return;
    }

    const a = document.createElement('a');
    a.setAttribute('href', url);
    if (newTab) {
      a.setAttribute('target', '_blank');
      a.setAttribute('rel', 'noopener noreferrer');
    }

    if (!range.collapsed) {
      try {
        range.surroundContents(a);
      } catch (e) {
        const fragment = range.extractContents();
        a.appendChild(fragment);
        range.insertNode(a);
      }
    } else {
      a.textContent = text || url;
      range.insertNode(a);
    }

    this._notifyChange();
    this._clearSavedRange();
  },

  /**
   * Remove link from selection.
   */
  removeLink() {
    const a = Sel.closest('a');
    if (!a) return;

    const parent = a.parentNode;
    while (a.firstChild) {
      parent.insertBefore(a.firstChild, a);
    }
    a.remove();

    this._notifyChange();
  },

  // ── HELPERS ────────────────────────────────────────

  /**
   * Get a range for insertion, falling back to the range saved
   * when a modal was opened (in case focus moved to the modal).
   */
  _getRange() {
    const saved = this.editor?.savedRange;
    if (saved) return saved.cloneRange();
    return Sel.getRange();
  },

  /**
   * Clear the saved modal range after use.
   */
  _clearSavedRange() {
    if (this.editor) {
      this.editor.savedRange = null;
    }
  },

  /**
   * Toggle inline formatting by wrapping/unwrapping with tag.
   */
  _toggleInline(tag) {
    const range = Sel.getRange();
    if (!range) return;

    if (range.collapsed) {
      const parent = this._getFormatParent(tag);
      if (parent) {
        this._unwrapFromParent(parent);
      }
      return;
    }

    if (this._isActiveElement(tag)) {
      this._unwrapFormat(tag);
    } else {
      const el = document.createElement(tag);
      try {
        range.surroundContents(el);
      } catch (e) {
        const fragment = range.extractContents();
        el.appendChild(fragment);
        range.insertNode(el);
      }
    }

    this._notifyChange();
  },

  /**
   * Check if selection is inside an element with the given tag.
   */
  _isActiveElement(tag) {
    const range = Sel.getRange();
    if (!range) return false;
    let node = range.commonAncestorContainer;
    if (node.nodeType === Node.TEXT_NODE) node = node.parentNode;

    const parentTag = node.closest(tag);
    if (parentTag) return true;

    if (range.startContainer === range.endContainer) {
      const parent = range.startContainer.parentElement;
      if (parent && parent.tagName.toLowerCase() === tag.toLowerCase()) return true;
    }

    return !!node.closest(tag);
  },

  /**
   * Unwrap the first matching inline format found in the selection.
   */
  _unwrapFormat(tag) {
    const range = Sel.getRange();
    if (!range || range.collapsed) return;

    let node = range.commonAncestorContainer;
    if (node.nodeType === Node.TEXT_NODE) node = node.parentNode;

    const target = tag ? node.closest(tag) : this._findFormatParent(node);
    if (!target) return;

    const parent = target.parentNode;
    const children = Array.from(target.childNodes);
    children.forEach(child => {
      parent.insertBefore(child, target);
    });
    target.remove();

    this._notifyChange();
  },

  /**
   * Find any formatting parent (strong, em, u, etc.).
   */
  _findFormatParent(node) {
    const formats = ['strong', 'em', 'u', 's', 'code', 'sub', 'sup', 'mark'];
    for (const tag of formats) {
      const el = node.closest(tag);
      if (el) return el;
    }
    return null;
  },

  /**
   * Get the immediate formatting parent.
   */
  _getFormatParent(tag) {
    const range = Sel.getRange();
    if (!range) return null;
    let node = range.startContainer;
    if (node.nodeType === Node.TEXT_NODE) node = node.parentNode;
    return node.closest(tag);
  },

  /**
   * Unwrap from a specific parent.
   */
  _unwrapFromParent(parent) {
    if (!parent) return;
    const grandParent = parent.parentNode;
    while (parent.firstChild) {
      grandParent.insertBefore(parent.firstChild, parent);
    }
    parent.remove();
    this._notifyChange();
  },

  /**
   * Toggle heading on a block.
   */
  _toggleHeading(block, tag) {
    const newBlock = document.createElement(tag);
    newBlock.innerHTML = block.innerHTML;
    block.parentNode.replaceChild(newBlock, block);
    Sel.placeCursorAtEnd(newBlock);
  },

  /**
   * Toggle list type.
   */
  _toggleList(type) {
    if (Sel.isInList(type)) {
      this._unlist();
    } else if (Sel.isInList()) {
      this._changeListType(type);
    } else {
      this._wrapInList(type);
    }
  },

  /**
   * Wrap current paragraphs in a list.
   */
  _wrapInList(type, attrs = {}) {
    const range = Sel.getRange();
    if (!range) return;

    const list = document.createElement(type);
    for (const [k, v] of Object.entries(attrs)) {
      list.setAttribute(k, v);
    }

    const blocks = this._getSelectedBlocks();
    if (blocks.length === 0) {
      const li = document.createElement('li');
      li.innerHTML = '<br>';
      list.appendChild(li);

      if (range.collapsed) {
        range.insertNode(list);
      }
    } else {
      blocks.forEach(block => {
        const li = document.createElement('li');
        li.innerHTML = block.innerHTML;
        list.appendChild(li);
        block.remove();
      });

      const cursorBlock = Sel.getBlockNode();
      if (cursorBlock) {
        cursorBlock.parentNode.insertBefore(list, cursorBlock);
        cursorBlock.remove();
      } else {
        range.insertNode(list);
      }
    }

    Sel.placeCursorAtEnd(list.querySelector('li') || list);
  },

  /**
   * Remove list formatting.
   */
  _unlist() {
    const item = Sel.getListItem();
    if (!item) return;

    const list = item.parentNode;
    const items = Array.from(list.children);

    items.forEach(li => {
      const p = document.createElement('p');
      p.innerHTML = li.innerHTML;
      list.parentNode.insertBefore(p, list);
    });

    list.remove();
  },

  /**
   * Change list type (ul ↔ ol).
   */
  _changeListType(type) {
    const item = Sel.getListItem();
    if (!item) return;
    const oldList = item.parentNode;
    const newList = document.createElement(type);

    Array.from(oldList.children).forEach(li => {
      newList.appendChild(li);
    });

    oldList.parentNode.replaceChild(newList, oldList);
  },

  /**
   * Get all block-level elements in the current selection.
   */
  _getSelectedBlocks() {
    const range = Sel.getRange();
    if (!range || range.collapsed) return [];

    const blocks = new Set();
    let node = range.startContainer;
    const endNode = range.endContainer;

    while (node) {
      if (node.nodeType === Node.ELEMENT_NODE) {
        const tag = node.tagName?.toLowerCase();
        if (['p','h1','h2','h3','h4','h5','h6','li','blockquote','pre','div'].includes(tag)) {
          blocks.add(node);
        }
      }
      if (node === endNode) break;
      if (node.nextSibling) {
        node = node.nextSibling;
      } else {
        node = node.parentNode?.nextSibling || null;
      }
    }

    return Array.from(blocks);
  },

  /**
   * Unwrap a block element (replace with its contents).
   */
  _unwrapBlock(block) {
    const parent = block.parentNode;
    while (block.firstChild) {
      parent.insertBefore(block.firstChild, block);
    }
    block.remove();
  },

  /**
   * Strip formatting from a document fragment, returning a text node.
   */
  _stripFormatting(fragment) {
    const text = fragment.textContent;
    return document.createTextNode(text);
  },

  /**
   * Notify the editor of content changes.
   */
  _notifyChange() {
    if (this.editor && this.editor.onChange) {
      this.editor.onChange();
    }
  }
};

export default Commands;
