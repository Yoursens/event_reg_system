/**
 * user-dashboard.js — Event Registration · Magazine Edition
 * Handles: search shortcuts, register confirmation, flash auto-dismiss,
 *          slot-bar animation, table row reveal, REST API modal
 */
(function () {
  'use strict';

  /* ══════════════════════════════════════════════════════════
     SEARCH
     ══════════════════════════════════════════════════════════ */

  const searchInput = document.getElementById('search-input');
  if (searchInput) {
    /* Clear + submit on Escape */
    searchInput.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        this.value = '';
        this.form && this.form.submit();
      }
    });
    /* Focus with '/' key (GitHub / Notion style) */
    document.addEventListener('keydown', function (e) {
      if (e.key === '/' && document.activeElement !== searchInput) {
        e.preventDefault();
        searchInput.focus();
      }
    });
  }

  /* ══════════════════════════════════════════════════════════
     REGISTER FORMS — confirm before submit
     ══════════════════════════════════════════════════════════ */

  document.querySelectorAll('form.er-reg-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      const titleEl = this.closest('tr') && this.closest('tr').querySelector('.er-event-title');
      const name    = titleEl ? titleEl.textContent.trim() : 'this event';
      if (!window.confirm('Register for "' + name + '"?')) {
        e.preventDefault();
      }
    });
  });

  /* ══════════════════════════════════════════════════════════
     FLASH MESSAGES — auto-dismiss after 4 s
     ══════════════════════════════════════════════════════════ */

  document.querySelectorAll('.er-flash').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
      el.style.opacity    = '0';
      el.style.transform  = 'translateX(-8px)';
      setTimeout(function () { el.remove(); }, 420);
    }, 4000);
  });

  /* ══════════════════════════════════════════════════════════
     SLOT BAR — entrance animation
     ══════════════════════════════════════════════════════════ */

  document.querySelectorAll('.er-slot-fill').forEach(function (bar) {
    var target = bar.style.width;
    bar.style.width = '0';
    requestAnimationFrame(function () {
      requestAnimationFrame(function () {
        bar.style.transition = 'width 0.7s cubic-bezier(.4,0,.2,1)';
        bar.style.width      = target;
      });
    });
  });

  /* ══════════════════════════════════════════════════════════
     TABLE ROWS — staggered fade-up on load
     ══════════════════════════════════════════════════════════ */

  document.querySelectorAll('.er-table tbody tr').forEach(function (row, i) {
    row.style.opacity        = '0';
    row.style.transform      = 'translateY(6px)';
    row.style.transition     = 'opacity 0.3s ease, transform 0.3s ease';
    row.style.transitionDelay = (i * 35) + 'ms';
    requestAnimationFrame(function () {
      requestAnimationFrame(function () {
        row.style.opacity   = '1';
        row.style.transform = 'none';
      });
    });
  });

  /* ══════════════════════════════════════════════════════════
     REST API MODAL
     ══════════════════════════════════════════════════════════ */

  var overlay   = document.getElementById('apiModal');
  var closeBtn  = document.getElementById('closeApiModal');
  var openBtns  = [
    document.getElementById('openApiModal'),
    document.getElementById('openApiModalSidebar')
  ];

  /** Open modal */
  function openModal() {
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
    var navBtn = document.getElementById('openApiModal');
    if (navBtn) navBtn.setAttribute('aria-expanded', 'true');
    if (closeBtn) closeBtn.focus();
  }

  /** Close modal */
  function closeModal() {
    overlay.classList.remove('open');
    document.body.style.overflow = '';
    var navBtn = document.getElementById('openApiModal');
    if (navBtn) navBtn.setAttribute('aria-expanded', 'false');
  }

  /* Bind open triggers */
  openBtns.forEach(function (btn) {
    if (btn) btn.addEventListener('click', openModal);
  });

  /* Bind close button */
  if (closeBtn) closeBtn.addEventListener('click', closeModal);

  /* Click outside modal box to close */
  if (overlay) {
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) closeModal();
    });
  }

  /* Escape key closes modal */
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && overlay && overlay.classList.contains('open')) {
      closeModal();
    }
  });

  /* ── Tabs ──────────────────────────────────────────────── */
  document.querySelectorAll('.er-api-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      /* Deactivate all */
      document.querySelectorAll('.er-api-tab').forEach(function (t) {
        t.classList.remove('active');
        t.setAttribute('aria-selected', 'false');
      });
      document.querySelectorAll('.er-api-panel').forEach(function (p) {
        p.classList.remove('active');
      });
      /* Activate clicked */
      this.classList.add('active');
      this.setAttribute('aria-selected', 'true');
      var panelId = 'panel-' + this.dataset.panel;
      var panel   = document.getElementById(panelId);
      if (panel) panel.classList.add('active');
    });
  });

  /* ── Endpoint accordion ────────────────────────────────── */
  document.querySelectorAll('.er-endpoint-head').forEach(function (head) {
    head.addEventListener('click', function () {
      var ep = document.getElementById(this.dataset.ep);
      if (ep) ep.classList.toggle('open');
    });
  });

  /* ── Copy-to-clipboard buttons ─────────────────────────── */
  document.querySelectorAll('.er-copy-btn').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation(); /* don't toggle accordion */
      var text = this.dataset.copy;
      if (!navigator.clipboard) return;
      var self = this;
      navigator.clipboard.writeText(text).then(function () {
        var orig = self.innerHTML;
        self.innerHTML = '<i class="ti ti-check"></i>';
        setTimeout(function () { self.innerHTML = orig; }, 1500);
      });
    });
  });

})();