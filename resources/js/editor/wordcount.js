/**
 * FET Editor — Word & Character Counter
 *
 * Tracks word count, character count, paragraph count, and reading time.
 */

export function createWordCounter(editor) {
  let wordCount = 0;
  let charCount = 0;
  let paraCount = 0;
  let readingTime = 0;

  const displayEl = editor.statsEl;

  /**
   * Calculate metrics from editor content.
   */
  function calculate() {
    const content = editor.getContent();
    const text = extractText(content);

    charCount = text.length;

    const words = text.trim() ? text.trim().split(/\s+/).filter(w => w.length > 0) : [];
    wordCount = words.length;

    paraCount = countParagraphs(content);

    readingTime = Math.max(1, Math.ceil(wordCount / 200));

    updateDisplay();
  }

  /**
   * Extract plain text from HTML content.
   */
  function extractText(html) {
    const temp = document.createElement('div');
    temp.innerHTML = html;
    return temp.textContent || temp.innerText || '';
  }

  /**
   * Count paragraphs (p, li, headings, blockquotes).
   */
  function countParagraphs(html) {
    const temp = document.createElement('div');
    temp.innerHTML = html;

    const blocks = temp.querySelectorAll('p, li, h1, h2, h3, h4, h5, h6, blockquote, pre');
    let count = 0;
    blocks.forEach(block => {
      if (block.textContent.trim().length > 0) count++;
    });

    return Math.max(1, count);
  }

  /**
   * Update the display element with calculated metrics.
   */
  function updateDisplay() {
    if (!displayEl) return;

    const wordsEl = displayEl.querySelector('[data-stat="words"]');
    const charsEl = displayEl.querySelector('[data-stat="chars"]');
    const parasEl = displayEl.querySelector('[data-stat="paragraphs"]');
    const timeEl = displayEl.querySelector('[data-stat="reading-time"]');

    if (wordsEl) {
      wordsEl.textContent = `${wordCount.toLocaleString()} words`;
    }
    if (charsEl) {
      charsEl.textContent = `${charCount.toLocaleString()} characters`;
    }
    if (parasEl) {
      parasEl.textContent = `${paraCount.toLocaleString()} paragraphs`;
    }
    if (timeEl) {
      timeEl.textContent = `${readingTime} min read`;
    }
  }

  /**
   * Get current stats.
   */
  function getStats() {
    return {
      words: wordCount,
      characters: charCount,
      paragraphs: paraCount,
      readingTime
    };
  }

  /**
   * Start observing.
   */
  function start() {
    // Calculate on editor content changes
    calculate();
  }

  /**
   * Destroy.
   */
  function destroy() {
    wordCount = 0;
    charCount = 0;
    paraCount = 0;
    readingTime = 0;
  }

  return {
    calculate,
    getStats,
    start,
    destroy
  };
}

export default createWordCounter;
