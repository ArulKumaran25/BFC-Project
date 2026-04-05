/**
 * BFC Hotel — Theme & Animation Engine
 * Handles: dark mode toggle, page transitions, scroll reveals, toasts
 */
(function () {
  'use strict';

  /* ─── 1. DARK MODE ─── */
  const THEME_KEY = 'bfc-theme';

  function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem(THEME_KEY, theme);
    updateToggleIcons(theme);
  }

  function getTheme() {
    const saved = localStorage.getItem(THEME_KEY);
    if (saved) return saved;
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }

  function toggleTheme() {
    const current = document.documentElement.getAttribute('data-theme') || 'light';
    applyTheme(current === 'dark' ? 'light' : 'dark');
  }

  function updateToggleIcons(theme) {
    document.querySelectorAll('.theme-toggle').forEach(btn => {
      const sun  = btn.querySelector('.icon-sun');
      const moon = btn.querySelector('.icon-moon');
      if (!sun || !moon) return;
      if (theme === 'dark') {
        sun.style.display  = 'block';
        moon.style.display = 'none';
        btn.title = 'Switch to Light Mode';
      } else {
        sun.style.display  = 'none';
        moon.style.display = 'block';
        btn.title = 'Switch to Dark Mode';
      }
    });
  }

  function injectThemeToggle() {
    const nav = document.querySelector('.bfc-nav');
    if (!nav || nav.querySelector('.theme-toggle')) return;
    const btn = document.createElement('button');
    btn.className = 'theme-toggle';
    btn.setAttribute('aria-label', 'Toggle dark mode');
    btn.title = 'Toggle dark mode';
    btn.innerHTML = `
      <i class="fa-solid fa-sun  icon-sun"  style="display:none"></i>
      <i class="fa-solid fa-moon icon-moon"></i>`;
    btn.addEventListener('click', toggleTheme);
    // Insert before hamburger or at end
    const hamburger = nav.querySelector('.hamburger');
    if (hamburger) nav.insertBefore(btn, hamburger);
    else nav.appendChild(btn);
  }

  /* ─── 2. PAGE ENTRY ANIMATION ─── */
  function initPageEntry() {
    document.body.classList.add('page-enter');
  }

  /* ─── 3. SMOOTH PAGE EXIT ─── */
  function initPageExit() {
    document.addEventListener('click', function (e) {
      const a = e.target.closest('a');
      if (!a) return;
      const href = a.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('javascript') ||
          href.startsWith('mailto') || href.startsWith('tel') ||
          a.target === '_blank' || e.ctrlKey || e.metaKey || e.shiftKey) return;
      // Internal navigation only
      const sameOrigin = !href.startsWith('http') || href.startsWith(window.location.origin);
      if (!sameOrigin) return;
      e.preventDefault();
      document.body.classList.add('page-exiting');
      setTimeout(() => { window.location.href = href; }, 220);
    });
  }

  /* ─── 4. SCROLL REVEAL ─── */
  function initScrollReveal() {
    const revealEls = document.querySelectorAll('.reveal');
    if (!revealEls.length) return;
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => observer.observe(el));
  }

  /* ─── 5. ANIMATED COUNTER ─── */
  function animateCounter(el, target, duration) {
    let start = 0;
    const step = target / (duration / 16);
    const timer = setInterval(() => {
      start += step;
      if (start >= target) { el.textContent = target + (el.dataset.suffix || ''); clearInterval(timer); return; }
      el.textContent = Math.floor(start) + (el.dataset.suffix || '');
    }, 16);
  }

  function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const target = parseInt(entry.target.dataset.counter);
          animateCounter(entry.target, target, 1200);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(el => observer.observe(el));
  }

  /* ─── 6. CARD STAGGER ANIMATION ─── */
  function initCardStagger() {
    const grids = document.querySelectorAll('.menu-grid, .grid-4, .grid-3, .grid-2');
    grids.forEach(grid => {
      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const cards = entry.target.querySelectorAll('.food-card, .feature-card, .review-card');
            cards.forEach((card, i) => {
              card.style.opacity = '0';
              card.style.transform = 'translateY(28px)';
              setTimeout(() => {
                card.style.transition = `opacity .45s ease, transform .45s ease`;
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
              }, i * 80);
            });
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.08 });
      observer.observe(grid);
    });
  }

  /* ─── 7. SMOOTH TOAST ─── */
  window.showToast = function (msg, type) {
    let t = document.getElementById('bfcToast');
    if (!t) {
      t = document.createElement('div');
      t.id = 'bfcToast';
      document.body.appendChild(t);
    }
    t.textContent = msg;
    t.className   = 'show' + (type ? ' toast-' + type : '');
    clearTimeout(t._timer);
    t._timer = setTimeout(() => t.classList.remove('show'), 2600);
  };

  /* ─── 8. RIPPLE EFFECT ON BUTTONS ─── */
  function initRipple() {
    document.addEventListener('click', e => {
      const btn = e.target.closest('.btn, .submit-btn, .add-btn, .checkout-cta, .place-btn');
      if (!btn) return;
      const circle   = document.createElement('span');
      const diameter = Math.max(btn.clientWidth, btn.clientHeight);
      const radius   = diameter / 2;
      const rect     = btn.getBoundingClientRect();
      circle.style.cssText = `
        position:absolute; border-radius:50%; pointer-events:none;
        width:${diameter}px; height:${diameter}px;
        left:${e.clientX - rect.left - radius}px;
        top:${e.clientY - rect.top - radius}px;
        background:rgba(255,255,255,.35);
        transform:scale(0); animation:rippleAnim .55s linear forwards;
        z-index:0;`;
      // ensure button is relative
      const pos = window.getComputedStyle(btn).position;
      if (pos === 'static') btn.style.position = 'relative';
      btn.style.overflow = 'hidden';
      btn.appendChild(circle);
      setTimeout(() => circle.remove(), 600);
    });
  }

  /* ─── 9. INPUT FOCUS GLOW ─── */
  function initInputAnimations() {
    document.querySelectorAll('.form-input, input, textarea, select').forEach(input => {
      input.addEventListener('focus', () => input.closest('.field-wrap, .input-icon-wrap')?.classList.add('focused'));
      input.addEventListener('blur',  () => input.closest('.field-wrap, .input-icon-wrap')?.classList.remove('focused'));
    });
  }

  /* ─── INJECT RIPPLE CSS ─── */
  function injectStyles() {
    if (document.getElementById('bfc-theme-styles')) return;
    const style = document.createElement('style');
    style.id = 'bfc-theme-styles';
    style.textContent = `
      @keyframes rippleAnim { to { transform:scale(3); opacity:0; } }
      .page-exiting { animation:pageExit .22s ease forwards !important; }
      @keyframes pageExit { from{opacity:1;transform:translateY(0)} to{opacity:0;transform:translateY(-8px)} }
      .field-wrap.focused i, .input-icon-wrap.focused i { color:var(--yellow-dark) !important; transition:color .2s; }
      #bfcToast { position:fixed;bottom:90px;left:50%;transform:translateX(-50%) translateY(10px);
        background:#1A1A1A;color:#fff;padding:12px 22px;border-radius:999px;
        font-size:.85rem;font-weight:600;z-index:9999;opacity:0;
        transition:opacity .28s,transform .28s;box-shadow:0 8px 30px rgba(0,0,0,.25);
        white-space:nowrap;pointer-events:none;font-family:'Inter',sans-serif; }
      #bfcToast.show { opacity:1; transform:translateX(-50%) translateY(0); }
      [data-theme="dark"] #bfcToast { background:#F1F5F9;color:#0F1117; }
    `;
    document.head.appendChild(style);
  }

  /* ─── BOOT ─── */
  // Apply theme IMMEDIATELY before DOM renders (prevents flash)
  applyTheme(getTheme());

  document.addEventListener('DOMContentLoaded', function () {
    injectStyles();
    injectThemeToggle();
    updateToggleIcons(getTheme());
    initPageEntry();
    initPageExit();
    initScrollReveal();
    initCounters();
    initCardStagger();
    initRipple();
    initInputAnimations();
  });

  // Listen for system theme changes
  window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
    if (!localStorage.getItem(THEME_KEY)) applyTheme(e.matches ? 'dark' : 'light');
  });

})();
