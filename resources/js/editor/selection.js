/**
 * FET Editor — Selection API Helpers
 *
 * Utility functions for working with the DOM Selection and Range APIs.
 */

export const SelectionUtils = {
  /**
   * Get the current selection range.
   */
  getRange() {
    const sel = window.getSelection();
    if (!sel || sel.rangeCount === 0) return null;
    return sel.getRangeAt(0);
  },

  /**
   * Get the selected text content.
   */
  getText() {
    const sel = window.getSelection();
    if (!sel || sel.isCollapsed) return '';
    return sel.toString();
  },

  /**
   * Get the anchor (start) node of the selection.
   */
  getAnchorNode() {
    const sel = window.getSelection();
    if (!sel) return null;
    return sel.anchorNode;
  },

  /**
   * Get the focus (end) node of the selection.
   */
  getFocusNode() {
    const sel = window.getSelection();
    if (!sel) return null;
    return sel.focusNode;
  },

  /**
   * Check if the current selection is collapsed (no text selected).
   */
  isCollapsed() {
    const sel = window.getSelection();
    return !sel || sel.isCollapsed;
  },

  /**
   * Check if the selection is within the editor content area.
   */
  isInEditor(editorElement) {
    const sel = window.getSelection();
    if (!sel || sel.rangeCount === 0) return false;
    const range = sel.getRangeAt(0);
    return editorElement.contains(range.commonAncestorContainer);
  },

  /**
   * Get the closest block-level element at the cursor position.
   */
  getBlockNode() {
    const range = this.getRange();
    if (!range) return null;

    let node = range.startContainer;
    if (node.nodeType === Node.TEXT_NODE) {
      node = node.parentNode;
    }

    while (node && node.nodeType === Node.ELEMENT_NODE) {
      const tag = node.tagName?.toLowerCase();
      if (['p','h1','h2','h3','h4','h5','h6','li','blockquote','pre','div'].includes(tag)) {
        return node;
      }
      node = node.parentNode;
    }
    return null;
  },

  /**
   * Get the active block element name (e.g., 'h1', 'p', 'li').
   */
  getBlockType() {
    const block = this.getBlockNode();
    if (!block) return 'p';
    return block.tagName.toLowerCase();
  },

  /**
   * Get the parent list item if inside a list.
   */
  getListItem() {
    const range = this.getRange();
    if (!range) return null;
    let node = range.startContainer;
    if (node.nodeType === Node.TEXT_NODE) node = node.parentNode;
    while (node && node !== document.body) {
      if (node.tagName === 'LI') return node;
      node = node.parentNode;
    }
    return null;
  },

  /**
   * Check if current block is inside a specific list type.
   */
  isInList(type = null) {
    const item = this.getListItem();
    if (!item) return false;
    const parent = item.parentNode;
    if (!type) return true;
    return parent.tagName.toLowerCase() === type;
  },

  /**
   * Save and restore selection bookmark using character offsets.
   */
  saveBookmark(container) {
    const range = this.getRange();
    if (!range) return null;

    const walker = document.createTreeWalker(container, NodeFilter.SHOW_TEXT, null, false);
    let charIndex = 0;
    let start = { node: null, offset: 0 };
    let end = { node: null, offset: 0 };

    while (walker.nextNode()) {
      const node = walker.currentNode;
      const nodeLen = node.textContent.length;

      if (!start.node && range.startContainer === node) {
        start = { node, offset: range.startOffset };
      }
      if (!end.node && range.endContainer === node) {
        end = { node, offset: range.endOffset };
      }

      charIndex += nodeLen;
    }

    return { start, end };
  },

  /**
   * Restore a previously saved bookmark.
   */
  restoreBookmark(bookmark) {
    if (!bookmark) return;

    const sel = window.getSelection();
    sel.removeAllRanges();
    const range = document.createRange();

    if (bookmark.start.node) {
      range.setStart(bookmark.start.node, bookmark.start.offset);
    }
    if (bookmark.end.node) {
      range.setEnd(bookmark.end.node, bookmark.end.offset);
    }

    sel.addRange(range);
  },

  /**
   * Wrap selection in a specific HTML element.
   */
  wrapSelection(tagName, attributes = {}) {
    const range = this.getRange();
    if (!range || range.collapsed) return;

    const wrapper = document.createElement(tagName);
    for (const [key, value] of Object.entries(attributes)) {
      wrapper.setAttribute(key, value);
    }

    try {
      range.surroundContents(wrapper);
    } catch (e) {
      const fragment = range.extractContents();
      wrapper.appendChild(fragment);
      range.insertNode(wrapper);
    }
  },

  /**
   * Unwrap a parent element matching the tag name.
   */
  unwrapElement(tagName) {
    const range = this.getRange();
    if (!range) return;

    let node = range.commonAncestorContainer;
    if (node.nodeType === Node.TEXT_NODE) node = node.parentNode;

    const target = node.closest(tagName);
    if (!target) return;

    const parent = target.parentNode;
    while (target.firstChild) {
      parent.insertBefore(target.firstChild, target);
    }
    parent.removeChild(target);
  },

  /**
   * Move cursor to end of element.
   */
  placeCursorAtEnd(element) {
    const range = document.createRange();
    const sel = window.getSelection();
    range.selectNodeContents(element);
    range.collapse(false);
    sel.removeAllRanges();
    sel.addRange(range);
  },

  /**
   * Move cursor to start of element.
   */
  placeCursorAtStart(element) {
    const range = document.createRange();
    const sel = window.getSelection();
    range.selectNodeContents(element);
    range.collapse(true);
    sel.removeAllRanges();
    sel.addRange(range);
  },

  /**
   * Find the nearest parent with a given tag name from current position.
   */
  closest(tagName) {
    const range = this.getRange();
    if (!range) return null;
    let node = range.commonAncestorContainer;
    if (node.nodeType === Node.TEXT_NODE) node = node.parentNode;
    return node.closest(tagName);
  }
};

export default SelectionUtils;
