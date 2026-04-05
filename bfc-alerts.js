/**
 * BFC Hotel — Custom Alert & Modal System  v1.0
 * ──────────────────────────────────────────────
 * API:
 *   BFCAlert.show(type, title, message, [options])  → shows a modal
 *   BFCAlert.confirm(title, message, [options])      → Promise<boolean>
 *   BFCAlert.loginRequired([message])                → Login-required modal
 *   BFCAlert.toast(message, [type], [durationMs])    → auto-dismiss toast
 *
 * Types: 'success' | 'error' | 'warning' | 'info'
 * Options for show():  { btnText, onConfirm }
 * Options for confirm(): { confirmText, cancelText, danger }
 *
 * Zero dependencies. Works alongside loader.js.
 */

(function (global) {
  'use strict';

  /* ── inject CSS once ── */
  var _cssInjected = false;
  function injectCSS() {
    if (_cssInjected) return;
    _cssInjected = true;
    var style = document.createElement('style');
    style.textContent = [
      /* ═══ OVERLAY ═══ */
      '.bfc-modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.52);backdrop-filter:blur(5px);-webkit-backdrop-filter:blur(5px);z-index:999990;display:flex;align-items:center;justify-content:center;padding:16px;opacity:0;transition:opacity .22s ease;}',
      '.bfc-modal-overlay.bfc-visible{opacity:1;}',

      /* ═══ MODAL BOX ═══ */
      '.bfc-modal{background:var(--bg-card,#fff);border:1px solid var(--border-color,#E5E7EB);border-radius:20px;padding:32px 28px 24px;max-width:420px;width:100%;position:relative;box-shadow:0 24px 64px rgba(0,0,0,.18);transform:scale(.9) translateY(12px);transition:transform .28s cubic-bezier(.34,1.3,.64,1),opacity .22s ease;opacity:0;text-align:center;font-family:\'Inter\',-apple-system,sans-serif;}',
      '.bfc-modal-overlay.bfc-visible .bfc-modal{transform:scale(1) translateY(0);opacity:1;}',
      '[data-theme="dark"] .bfc-modal{background:var(--bg-card,#1a1d2e);border-color:var(--border-color,rgba(255,255,255,.08));}',

      /* close × */
      '.bfc-modal-close{position:absolute;top:14px;right:14px;width:30px;height:30px;border-radius:50%;border:none;background:var(--grey-100,#F3F4F6);color:var(--text-muted,#9CA3AF);font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .18s;}',
      '.bfc-modal-close:hover{background:var(--grey-200,#E5E7EB);color:var(--text-primary,#111);}',
      '[data-theme="dark"] .bfc-modal-close{background:rgba(255,255,255,.08);color:rgba(255,255,255,.45);}',
      '[data-theme="dark"] .bfc-modal-close:hover{background:rgba(255,255,255,.14);color:#fff;}',

      /* icon ring */
      '.bfc-modal-icon{width:70px;height:70px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;font-size:1.9rem;}',
      '.bfc-modal-icon.success{background:#DCFCE7;color:#16A34A;}',
      '.bfc-modal-icon.error{background:#FEE2E2;color:#DC2626;}',
      '.bfc-modal-icon.warning{background:#FEF9C3;color:#D97706;}',
      '.bfc-modal-icon.info{background:#EFF6FF;color:#2563EB;}',
      '.bfc-modal-icon.login{background:var(--yellow-light,#FFF8E1);color:var(--yellow-dark,#F59E0B);}',
      '[data-theme="dark"] .bfc-modal-icon.success{background:rgba(22,163,74,.15);}',
      '[data-theme="dark"] .bfc-modal-icon.error{background:rgba(220,38,38,.15);}',
      '[data-theme="dark"] .bfc-modal-icon.warning{background:rgba(217,119,6,.15);}',
      '[data-theme="dark"] .bfc-modal-icon.info{background:rgba(37,99,235,.15);}',
      '[data-theme="dark"] .bfc-modal-icon.login{background:rgba(255,193,7,.12);}',

      /* title + message */
      '.bfc-modal-title{font-size:1.18rem;font-weight:800;color:var(--text-primary,#111);letter-spacing:-.3px;margin-bottom:8px;}',
      '.bfc-modal-msg{font-size:.875rem;color:var(--text-secondary,#6B7280);line-height:1.65;margin-bottom:24px;}',
      '[data-theme="dark"] .bfc-modal-title{color:#f1f5f9;}',
      '[data-theme="dark"] .bfc-modal-msg{color:rgba(255,255,255,.55);}',

      /* accent top bar per type */
      '.bfc-modal::before{content:\'\';position:absolute;top:0;left:0;right:0;height:3px;border-radius:20px 20px 0 0;}',
      '.bfc-modal.success::before{background:linear-gradient(90deg,#16A34A,#4ADE80);}',
      '.bfc-modal.error::before{background:linear-gradient(90deg,#DC2626,#F87171);}',
      '.bfc-modal.warning::before,.bfc-modal.login::before{background:linear-gradient(90deg,#FFC107,#F59E0B);}',
      '.bfc-modal.info::before{background:linear-gradient(90deg,#2563EB,#60A5FA);}',

      /* buttons row */
      '.bfc-modal-btns{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;}',
      '.bfc-modal-btn{padding:10px 24px;border-radius:999px;font-size:.875rem;font-weight:700;cursor:pointer;border:none;transition:all .18s;font-family:\'Inter\',sans-serif;min-width:110px;}',
      '.bfc-modal-btn:hover{transform:translateY(-1px);}',
      '.bfc-modal-btn.primary{background:var(--yellow,#FFC107);color:#111;}',
      '.bfc-modal-btn.primary:hover{background:var(--yellow-dark,#F59E0B);box-shadow:0 4px 16px rgba(255,193,7,.4);}',
      '.bfc-modal-btn.danger{background:#DC2626;color:#fff;}',
      '.bfc-modal-btn.danger:hover{background:#B91C1C;box-shadow:0 4px 14px rgba(220,38,38,.4);}',
      '.bfc-modal-btn.ghost{background:transparent;color:var(--text-secondary,#6B7280);border:1.5px solid var(--border-color,#E5E7EB);}',
      '.bfc-modal-btn.ghost:hover{background:var(--grey-100,#F3F4F6);color:var(--text-primary,#111);}',
      '[data-theme="dark"] .bfc-modal-btn.ghost{border-color:rgba(255,255,255,.12);color:rgba(255,255,255,.5);}',
      '[data-theme="dark"] .bfc-modal-btn.ghost:hover{background:rgba(255,255,255,.07);color:#fff;}',

      /* ═══ TOAST ═══ */
      '.bfc-toast-port{position:fixed;bottom:28px;right:22px;z-index:999995;display:flex;flex-direction:column;gap:10px;pointer-events:none;}',
      '.bfc-toast{display:flex;align-items:center;gap:11px;padding:12px 18px;border-radius:14px;background:var(--bg-card,#fff);border:1px solid var(--border-color,#E5E7EB);box-shadow:0 8px 32px rgba(0,0,0,.14);font-family:\'Inter\',sans-serif;font-size:.845rem;font-weight:600;color:var(--text-primary,#111);min-width:240px;max-width:320px;pointer-events:auto;animation:toastSlide .3s cubic-bezier(.34,1.3,.64,1) both;}',
      '@keyframes toastSlide{from{opacity:0;transform:translateX(20px) scale(.95)}to{opacity:1;transform:none}}',
      '.bfc-toast.out{animation:toastOut .25s ease forwards;}',
      '@keyframes toastOut{to{opacity:0;transform:translateX(20px) scale(.95)}}',
      '.bfc-toast-icon{width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.85rem;}',
      '.bfc-toast.success .bfc-toast-icon{background:#DCFCE7;color:#16A34A;}',
      '.bfc-toast.error .bfc-toast-icon{background:#FEE2E2;color:#DC2626;}',
      '.bfc-toast.warning .bfc-toast-icon{background:#FEF9C3;color:#D97706;}',
      '.bfc-toast.info .bfc-toast-icon{background:#EFF6FF;color:#2563EB;}',
      '.bfc-toast-bar{position:absolute;bottom:0;left:0;height:3px;border-radius:0 0 14px 14px;background:var(--yellow,#FFC107);animation:toastBar linear forwards;}',
      '.bfc-toast.success .bfc-toast-bar{background:#16A34A;}',
      '.bfc-toast.error .bfc-toast-bar{background:#DC2626;}',
      '.bfc-toast.warning .bfc-toast-bar{background:#D97706;}',
      '@keyframes toastBar{from{width:100%}to{width:0%}}',
      '[data-theme="dark"] .bfc-toast{background:var(--bg-card,#1e2130);border-color:rgba(255,255,255,.1);color:#f1f5f9;}',

      /* ═══ prefers-reduced-motion ═══ */
      '@media(prefers-reduced-motion:reduce){.bfc-modal,.bfc-modal-overlay,.bfc-toast{transition:none!important;animation:none!important;}}',
    ].join('');
    document.head.appendChild(style);
  }

  /* ════════════════════
     HELPERS
   ════════════════════ */
  var ICONS = {
    success : '<i class="fa-solid fa-circle-check"></i>',
    error   : '<i class="fa-solid fa-circle-xmark"></i>',
    warning : '<i class="fa-solid fa-triangle-exclamation"></i>',
    info    : '<i class="fa-solid fa-circle-info"></i>',
    login   : '<i class="fa-solid fa-lock"></i>',
  };

  var _activeOverlay = null;
  var _activeResolve = null;

  function ensureToastPort() {
    var p = document.getElementById('bfcToastPort');
    if (!p) {
      p = document.createElement('div');
      p.id = 'bfcToastPort';
      p.className = 'bfc-toast-port';
      document.body.appendChild(p);
    }
    return p;
  }

  function closeModal(overlay, resolveValue) {
    if (!overlay) return;
    overlay.classList.remove('bfc-visible');
    setTimeout(function () { if (overlay.parentNode) overlay.parentNode.removeChild(overlay); }, 280);
    document.body.style.overflow = '';
    if (_activeOverlay === overlay) {
      _activeOverlay = null;
      if (_activeResolve) { _activeResolve(resolveValue); _activeResolve = null; }
    }
  }

  function trapFocus(modal) {
    var focusable = modal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
    var first = focusable[0], last = focusable[focusable.length - 1];
    if (first) first.focus();
    modal.addEventListener('keydown', function (e) {
      if (e.key === 'Tab') {
        if (e.shiftKey) { if (document.activeElement === first) { e.preventDefault(); last.focus(); } }
        else { if (document.activeElement === last) { e.preventDefault(); first.focus(); } }
      }
      if (e.key === 'Escape') closeModal(_activeOverlay, false);
    });
  }

  /* ════════════════════
     CORE: build + show modal
   ════════════════════ */
  function buildModal(type, title, message, buttons) {
    injectCSS();

    /* close any existing modal */
    if (_activeOverlay) closeModal(_activeOverlay, false);

    var overlay = document.createElement('div');
    overlay.className = 'bfc-modal-overlay';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', title);

    var icon = ICONS[type] || ICONS.info;

    var btnsHTML = buttons.map(function (b) {
      return '<button class="bfc-modal-btn ' + (b.cls || 'primary') + '" id="' + (b.id || '') + '">' + b.label + '</button>';
    }).join('');

    overlay.innerHTML =
      '<div class="bfc-modal ' + type + '">' +
        '<button class="bfc-modal-close" id="bfcModalClose" aria-label="Close">&times;</button>' +
        '<div class="bfc-modal-icon ' + type + '">' + icon + '</div>' +
        '<div class="bfc-modal-title">' + title + '</div>' +
        '<div class="bfc-modal-msg">' + message + '</div>' +
        '<div class="bfc-modal-btns">' + btnsHTML + '</div>' +
      '</div>';

    document.body.appendChild(overlay);
    document.body.style.overflow = 'hidden';
    _activeOverlay = overlay;

    /* animate in */
    requestAnimationFrame(function () {
      requestAnimationFrame(function () { overlay.classList.add('bfc-visible'); });
    });

    /* close on backdrop click */
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) closeModal(overlay, false);
    });

    /* close button */
    var closeBtn = overlay.querySelector('#bfcModalClose');
    if (closeBtn) closeBtn.addEventListener('click', function () { closeModal(overlay, false); });

    trapFocus(overlay.querySelector('.bfc-modal'));
    return overlay;
  }

  /* ════════════════════
     PUBLIC API
   ════════════════════ */
  var BFCAlert = {

    /**
     * Show a simple informational/success/error/warning modal.
     * @param {'success'|'error'|'warning'|'info'} type
     * @param {string} title
     * @param {string} message
     * @param {object} [opts]  { btnText, onConfirm }
     */
    show: function (type, title, message, opts) {
      opts = opts || {};
      var overlay = buildModal(type, title, message, [
        { label: opts.btnText || 'Got it', cls: 'primary', id: 'bfcModalOk' }
      ]);
      var okBtn = overlay.querySelector('#bfcModalOk');
      if (okBtn) okBtn.addEventListener('click', function () {
        closeModal(overlay, true);
        if (typeof opts.onConfirm === 'function') opts.onConfirm();
      });
    },

    /**
     * Show a confirmation dialog. Returns a Promise that resolves to true/false.
     * @param {string} title
     * @param {string} message
     * @param {object} [opts]  { confirmText, cancelText, danger }
     */
    confirm: function (title, message, opts) {
      opts = opts || {};
      return new Promise(function (resolve) {
        _activeResolve = resolve;
        var dangerCls = opts.danger !== false ? 'danger' : 'primary';
        var overlay = buildModal('warning', title, message, [
          { label: opts.confirmText || 'Yes, Remove', cls: dangerCls, id: 'bfcModalYes' },
          { label: opts.cancelText  || 'Cancel',      cls: 'ghost',   id: 'bfcModalNo'  },
        ]);
        overlay.querySelector('#bfcModalYes').addEventListener('click', function () { closeModal(overlay, true); });
        overlay.querySelector('#bfcModalNo').addEventListener('click',  function () { closeModal(overlay, false); });
      });
    },

    /**
     * Special "Login Required" modal with a Login CTA.
     * @param {string} [message]
     */
    loginRequired: function (message) {
      injectCSS();
      if (_activeOverlay) closeModal(_activeOverlay, false);

      var overlay = document.createElement('div');
      overlay.className = 'bfc-modal-overlay';
      overlay.setAttribute('role', 'dialog');
      overlay.setAttribute('aria-modal', 'true');
      overlay.setAttribute('aria-label', 'Login Required');

      overlay.innerHTML =
        '<div class="bfc-modal login">' +
          '<button class="bfc-modal-close" id="bfcModalClose" aria-label="Close">&times;</button>' +
          '<div class="bfc-modal-icon login">' + ICONS.login + '</div>' +
          '<div class="bfc-modal-title">Login Required</div>' +
          '<div class="bfc-modal-msg">' + (message || 'Please login to add items to your cart.') + '</div>' +
          '<div class="bfc-modal-btns">' +
            '<button class="bfc-modal-btn primary" id="bfcLoginBtn"><i class="fa-solid fa-right-to-bracket"></i> Login</button>' +
            '<button class="bfc-modal-btn ghost"   id="bfcCancelBtn">Cancel</button>' +
          '</div>' +
        '</div>';

      document.body.appendChild(overlay);
      document.body.style.overflow = 'hidden';
      _activeOverlay = overlay;

      requestAnimationFrame(function () {
        requestAnimationFrame(function () { overlay.classList.add('bfc-visible'); });
      });

      overlay.addEventListener('click', function (e) { if (e.target === overlay) closeModal(overlay, false); });
      overlay.querySelector('#bfcModalClose').addEventListener('click',  function () { closeModal(overlay, false); });
      overlay.querySelector('#bfcCancelBtn').addEventListener('click',   function () { closeModal(overlay, false); });
      overlay.querySelector('#bfcLoginBtn').addEventListener('click', function () {
        closeModal(overlay, false);
        window.location.href = 'login.php';
      });

      trapFocus(overlay.querySelector('.bfc-modal'));
    },

    /**
     * Auto-dismiss toast notification.
     * @param {string} message
     * @param {'success'|'error'|'warning'|'info'} [type]
     * @param {number} [duration]  milliseconds (default 3000)
     */
    toast: function (message, type, duration) {
      injectCSS();
      type     = type     || 'success';
      duration = duration || 3000;

      var toastIcon = {
        success : '<i class="fa-solid fa-circle-check"></i>',
        error   : '<i class="fa-solid fa-circle-xmark"></i>',
        warning : '<i class="fa-solid fa-triangle-exclamation"></i>',
        info    : '<i class="fa-solid fa-circle-info"></i>',
      }[type] || '<i class="fa-solid fa-circle-info"></i>';

      var port = ensureToastPort();
      var t = document.createElement('div');
      t.className = 'bfc-toast ' + type;
      t.style.position = 'relative';
      t.style.overflow = 'hidden';
      t.innerHTML =
        '<div class="bfc-toast-icon">' + toastIcon + '</div>' +
        '<span>' + message + '</span>' +
        '<div class="bfc-toast-bar" style="animation-duration:' + duration + 'ms"></div>';
      port.appendChild(t);

      setTimeout(function () {
        t.classList.add('out');
        setTimeout(function () { if (t.parentNode) t.parentNode.removeChild(t); }, 280);
      }, duration);
    },
  };

  global.BFCAlert = BFCAlert;

})(window);
