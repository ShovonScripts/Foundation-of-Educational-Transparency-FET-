/**
 * FET Editor — Fullscreen Mode
 *
 * Uses the Fullscreen API to toggle fullscreen editing.
 */

export function createFullscreen(editor) {
  let isFullscreen = false;

  /**
   * Toggle fullscreen mode.
   */
  function toggle() {
    if (isFullscreen) {
      exit();
    } else {
      enter();
    }
  }

  /**
   * Enter fullscreen mode.
   */
  function enter() {
    const el = editor.container;

    if (el.requestFullscreen) {
      el.requestFullscreen().catch(() => fallbackEnter());
    } else if (el.webkitRequestFullscreen) {
      el.webkitRequestFullscreen();
    } else if (el.msRequestFullscreen) {
      el.msRequestFullscreen();
    } else {
      fallbackEnter();
    }

    isFullscreen = true;
    el.classList.add('is-fullscreen');
    updateToolbar();
  }

  /**
   * Exit fullscreen mode.
   */
  function exit() {
    if (document.fullscreenElement) {
      document.exitFullscreen().catch(() => {});
    } else if (document.webkitFullscreenElement) {
      document.webkitExitFullscreen();
    } else if (document.msFullscreenElement) {
      document.msExitFullscreen();
    }

    fallbackExit();
  }

  /**
   * Fallback for browsers without Fullscreen API support.
   */
  function fallbackEnter() {
    editor.container.classList.add('is-fullscreen');
    document.body.style.overflow = 'hidden';
    isFullscreen = true;
    updateToolbar();
    editor.contentEl.focus();
  }

  function fallbackExit() {
    editor.container.classList.remove('is-fullscreen');
    document.body.style.overflow = '';
    isFullscreen = false;
    updateToolbar();
  }

  /**
   * Update toolbar fullscreen button active state.
   */
  function updateToolbar() {
    if (editor.toolbar) {
      editor.toolbar.setActive('fullscreen', isFullscreen);
    }
  }

  /**
   * Handle fullscreen change events.
   */
  function handleFullscreenChange() {
    const isFS = !!document.fullscreenElement ||
                 !!document.webkitFullscreenElement ||
                 !!document.msFullscreenElement;

    if (!isFS && isFullscreen) {
      editor.container.classList.remove('is-fullscreen');
      document.body.style.overflow = '';
      isFullscreen = false;
      updateToolbar();
    }
  }

  /**
   * Start listening.
   */
  function start() {
    document.addEventListener('fullscreenchange', handleFullscreenChange);
    document.addEventListener('webkitfullscreenchange', handleFullscreenChange);
    document.addEventListener('MSFullscreenChange', handleFullscreenChange);

    // Escape key handler is in keyboard.js
  }

  /**
   * Destroy.
   */
  function destroy() {
    if (isFullscreen) exit();
    document.removeEventListener('fullscreenchange', handleFullscreenChange);
    document.removeEventListener('webkitfullscreenchange', handleFullscreenChange);
    document.removeEventListener('MSFullscreenChange', handleFullscreenChange);
  }

  return {
    toggle,
    enter,
    exit,
    get isFullscreen() { return isFullscreen; },
    start,
    destroy
  };
}

export default createFullscreen;
