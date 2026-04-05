/**
 * BFC Hotel — Global Loader & Animation Utilities v1.0
 * ─────────────────────────────────────────────────────
 * Provides:
 *   • Top progress bar (YouTube-style) on page navigation
 *   • Smooth page exit/enter transitions
 *   • Button loading state helpers (BFCLoader.btnLoad / btnDone)
 *   • Auto-attach loading state to auth form submit buttons
 *
 * Zero impact on PHP logic, cart storage, or existing JS business logic.
 */
(function () {
  'use strict';

  /* ── Respect prefers-reduced-motion ── */
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ════════════════════════════════════
     TOP PROGRESS BAR
   ════════════════════════════════════ */
  let topBarFill = null;
  let topBarTimer = null;

  function ensureTopBar() {
    if (document.getElementById('bfc-top-bar')) {
      topBarFill = document.getElementById('bfc-top-bar-fill');
      return;
    }
    const bar = document.createElement('div');
    bar.id = 'bfc-top-bar';
    bar.innerHTML = '<div id="bfc-top-bar-fill"></div>';
    document.body.appendChild(bar);
    topBarFill = document.getElementById('bfc-top-bar-fill');
  }

  function showTopBar() {
    if (reduced) return;
    ensureTopBar();
    topBarFill.style.transition = 'none';
    topBarFill.style.width = '0%';
    topBarFill.style.opacity = '1';
    clearTimeout(topBarTimer);
    requestAnimationFrame(function () {
      requestAnimationFrame(function () {
        topBarFill.style.transition = 'width 0.45s ease';
        topBarFill.style.width = '65%';
        topBarTimer = setTimeout(function () {
          topBarFill.style.transition = 'width 1.5s ease';
          topBarFill.style.width = '88%';
        }, 450);
      });
    });
  }

  function hideTopBar() {
    if (reduced) return;
    ensureTopBar();
    clearTimeout(topBarTimer);
    topBarFill.style.transition = 'width 0.2s ease';
    topBarFill.style.width = '100%';
    setTimeout(function () {
      topBarFill.style.transition = 'opacity 0.28s ease';
      topBarFill.style.opacity = '0';
      setTimeout(function () {
        topBarFill.style.width = '0%';
        topBarFill.style.opacity = '1';
        topBarFill.style.transition = 'none';
      }, 320);
    }, 220);
  }

  /* ════════════════════════════════════
     PAGE TRANSITIONS
   ════════════════════════════════════ */
  function triggerPageEnter() {
    if (reduced) return;
    document.body.classList.add('page-enter');
  }

  /* Intercept all same-origin <a> clicks for page-exit animation */
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a');
    if (!a) return;
    var href = a.getAttribute('href');
    if (!href) return;
    /* Skip: anchors, javascript:, mailto:, external, new tab, modifier keys */
    if (
      href.startsWith('#') ||
      href.startsWith('javascript') ||
      href.startsWith('mailto') ||
      href.startsWith('http') ||
      a.target === '_blank' ||
      e.metaKey || e.ctrlKey || e.shiftKey || e.altKey
    ) return;

    e.preventDefault();
    showTopBar();

    if (!reduced) {
      document.body.classList.remove('page-enter');
      document.body.classList.add('page-exiting');
    }

    setTimeout(function () {
      window.location.href = href;
    }, reduced ? 0 : 210);
  });

  /* On page load — hide the bar and run enter animation */
  window.addEventListener('pageshow', function () {
    hideTopBar();
    triggerPageEnter();
  });

  /* Fallback for pages without bfhpageshow */
  if (document.readyState === 'complete') {
    hideTopBar();
    triggerPageEnter();
  } else {
    window.addEventListener('load', function () {
      hideTopBar();
      triggerPageEnter();
    });
  }

  /* ════════════════════════════════════
     BUTTON LOADING HELPERS
   ════════════════════════════════════ */
  window.BFCLoader = {
    /**
     * Put a button into a loading state.
     * @param {HTMLElement} btn
     * @param {string}      [label]  Optional text to replace button content
     */
    btnLoad: function (btn, label) {
      if (!btn) return;
      btn._origHTML     = btn.innerHTML;
      btn._origDisabled = btn.disabled;
      btn.disabled = true;
      btn.classList.add('btn-loading');
      var dotsHTML = '<span class="btn-dots"><span></span><span></span><span></span></span>';
      btn.innerHTML = (label != null ? label : btn.textContent.trim()) + ' ' + dotsHTML;
    },

    /** Restore button to its original state. */
    btnDone: function (btn) {
      if (!btn) return;
      btn.disabled = !!btn._origDisabled;
      btn.classList.remove('btn-loading');
      if (btn._origHTML !== undefined) btn.innerHTML = btn._origHTML;
    },

    /** Show a brief success state, then restore. */
    btnSuccess: function (btn, text, icon) {
      if (!btn) return;
      btn.disabled = true;
      btn.classList.remove('btn-loading');
      btn.classList.add('btn-success-state');
      btn.innerHTML = (icon || '<i class="fa-solid fa-check"></i>') + ' ' + (text || 'Done!');
      var me = this;
      setTimeout(function () {
        btn.classList.remove('btn-success-state');
        me.btnDone(btn);
      }, 1800);
    }
  };

  /* ════════════════════════════════════
     AUTO-ATTACH: AUTH FORM SUBMIT BUTTONS
     (login.php, signup.php)
   ════════════════════════════════════ */
  document.addEventListener('DOMContentLoaded', function () {
    /* Target .submit-btn buttons inside <form> — but NOT .place-btn (checkout handles its own) */
    var formBtns = document.querySelectorAll('form .submit-btn[type="submit"]');
    formBtns.forEach(function (btn) {
      var form = btn.closest('form');
      if (!form) return;
      form.addEventListener('submit', function () {
        /* Small delay so browser native validation + PHP can still run */
        setTimeout(function () {
          if (btn.disabled) return; /* already handled */
          window.BFCLoader.btnLoad(btn);
        }, 30);
      });
    });
  });

})();
