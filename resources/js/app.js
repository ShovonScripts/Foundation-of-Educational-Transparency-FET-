import './bootstrap';
import Collapse from '@alpinejs/collapse';
import Sort from '@alpinejs/sort';

document.documentElement.classList.add('js');

const registerAlpine = (Alpine) => {
  if (window.__fetAlpineRegistered) return;
  window.__fetAlpineRegistered = true;

  Alpine.plugin(Collapse);
  Alpine.plugin(Sort);

/*
 * ─── NAVIGATION STORE ─────────────────────────────────────
 * Mobile menu toggle + shrink-on-scroll behavior.
 * Also tracks scroll direction for header hide/show.
 */
Alpine.store('navigation', {
  mobileOpen: false,
  scrolled: false,
  hidden: false,
  lastScrollY: 0,
  headerHeight: 0,
  lastTrigger: null,

  init() {
    this.initScrollDetection();
    this.measureHeader();
    window.addEventListener('resize', () => this.measureHeader(), { passive: true });
  },

  measureHeader() {
    const header = document.querySelector('header');
    this.headerHeight = header ? header.offsetHeight : 0;
  },

  toggleMobile() {
    if (window.innerWidth >= 1024) return;
    this.measureHeader();
    const opening = !this.mobileOpen;
    this.mobileOpen = opening;
    const overflow = opening ? 'hidden' : '';
    document.body.style.overflow = overflow;
    document.documentElement.style.overflow = overflow;
    if (opening) {
      this.lastTrigger = document.activeElement;
      Alpine.nextTick(() => {
        const menu = document.querySelector('[data-mobile-menu]');
        const first = menu?.querySelector('a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])');
        first?.focus();
      });
    } else {
      this.lastTrigger?.focus?.();
      this.lastTrigger = null;
    }
  },

  closeMobile() {
    if (!this.mobileOpen) return;
    this.mobileOpen = false;
    document.body.style.overflow = '';
    document.documentElement.style.overflow = '';
    this.lastTrigger?.focus?.();
    this.lastTrigger = null;
  },

  trapFocus(e) {
    const menu = document.querySelector('[data-mobile-menu]');
    if (!menu) return;
    const focusables = [...menu.querySelectorAll('a[href], button:not([disabled]), input:not([type="hidden"]), select, textarea, [tabindex]:not([tabindex="-1"])')]
      .filter(el => el.offsetParent !== null);
    if (!focusables.length) return;
    const first = focusables[0];
    const last = focusables[focusables.length - 1];
    if (e.shiftKey && (document.activeElement === first || document.activeElement === menu)) {
      e.preventDefault();
      last.focus();
    } else if (!e.shiftKey && document.activeElement === last) {
      e.preventDefault();
      first.focus();
    }
  },

  initScrollDetection() {
    if (typeof window === 'undefined') return;
    this.lastScrollY = window.scrollY;
    window.addEventListener('scroll', () => {
      requestAnimationFrame(() => {
        const currentScroll = window.scrollY;
        this.scrolled = currentScroll > 40;
        this.hidden = currentScroll > 300 && currentScroll > this.lastScrollY;
        this.lastScrollY = currentScroll;
      });
    }, { passive: true });
  },
});

/*
 * ─── SCROLL REVEAL STORE ──────────────────────────────────
 * Manages the intersection observer for scroll-triggered
 * animations.  Elements with class "animate" get watched.
 */
Alpine.store('reveal', {
  observer: null,

  init() {
    if (typeof window === 'undefined') return;

    if (!('IntersectionObserver' in window)) {
      document.querySelectorAll('.animate').forEach((el) => el.classList.add('visible'));
      return;
    }

    this.observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          this.observer.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.08,
      rootMargin: '0px 0px -40px 0px',
    });

    this.observeAll();
  },

  observe(el) {
    if (this.observer && el) this.observer.observe(el);
  },

  observeAll() {
    document.querySelectorAll('.animate').forEach((el) => {
      this.observer.observe(el);
    });
  },

  refresh() {
    if (this.observer) this.observer.disconnect();
    this.init();
  },
});

/*
 * ─── READING PROGRESS ────────────────────────────────────
 * Tracks scroll depth and updates a progress bar element.
 */
Alpine.store('readingProgress', {
  value: 0,
  ticking: false,

  init() {
    if (typeof window === 'undefined') return;
    window.addEventListener('scroll', () => {
      if (!this.ticking) {
        requestAnimationFrame(() => {
          const scrollTop = window.scrollY;
          const docHeight = document.documentElement.scrollHeight - window.innerHeight;
          this.value = docHeight > 0 ? Math.min((scrollTop / docHeight) * 100, 100) : 0;
          this.ticking = false;
        });
        this.ticking = true;
      }
    }, { passive: true });
  },
});

/*
 * ─── COUNT UP ─────────────────────────────────────────────
 * Animate a number from 0 to a target value.
 * Usage: x-init="$store.countUp.animate($el, target, duration)"
 */
Alpine.store('countUp', {
  animate(el, target, duration = 1500) {
    if (!el) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      el.textContent = target.toLocaleString();
      return;
    }
    const start = performance.now();
    const from = 0;

    const step = (now) => {
      const elapsed = now - start;
      const progress = Math.min(elapsed / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = Math.floor(from + (target - from) * eased);

      el.textContent = current.toLocaleString();

      if (progress < 1) {
        requestAnimationFrame(step);
      } else {
        el.textContent = target.toLocaleString();
      }
    };

    requestAnimationFrame(step);
  },
});

/*
 * ─── TOAST / NOTIFICATION STORE ──────────────────────────
 * Global toast notification system.
 * Usage: $store.toast.show('Message', 'success')
 */
Alpine.store('toast', {
  items: [],
  id: 0,

  show(message, type = 'info', duration = 4000) {
    const id = ++this.id;
    this.items.push({ id, message, type });
    if (duration > 0) {
      setTimeout(() => this.remove(id), duration);
    }
  },

  remove(id) {
    this.items = this.items.filter((item) => item.id !== id);
  },

  success(msg) { this.show(msg, 'success'); },
  error(msg) { this.show(msg, 'error'); },
  warning(msg) { this.show(msg, 'warning'); },
  info(msg) { this.show(msg, 'info'); },
});
};

if (window.Alpine) {
  registerAlpine(window.Alpine);
} else {
  document.addEventListener('livewire:init', () => {
    if (window.Alpine) registerAlpine(window.Alpine);
  });
}

document.addEventListener('livewire:navigated', () => {
  window.Alpine?.store('reveal')?.refresh();
});
