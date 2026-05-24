/**
 * user-events.js — Browse Events · Magazine Edition
 * Handles: search shortcuts, register confirmation, flash auto-dismiss,
 *          slot bar animations, table row reveals
 */
(function () {
  'use strict';

  /* ── Search: clear on Escape ──────────────────────────────── */
  const searchInput = document.getElementById('search-input');
  if (searchInput) {
    searchInput.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        this.value = '';
        this.form && this.form.submit();
      }
    });
    /* Focus search with '/' key (like GitHub / Notion) */
    document.addEventListener('keydown', function (e) {
      if (e.key === '/' && document.activeElement !== searchInput) {
        e.preventDefault();
        searchInput.focus();
      }
    });
  }

  /* ── Register forms: confirm before submit ────────────────── */
  document.querySelectorAll('form.er-reg-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      const titleEl = this.closest('tr')?.querySelector('.er-event-title');
      const name = titleEl ? titleEl.textContent.trim() : 'this event';
      const confirmed = window.confirm('Register for "' + name + '"?');
      if (!confirmed) e.preventDefault();
    });
  });

  /* ── Flash messages: auto-dismiss after 4 s ──────────────── */
  document.querySelectorAll('.er-flash').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
      el.style.opacity = '0';
      el.style.transform = 'translateX(-8px)';
      setTimeout(function () { el.remove(); }, 420);
    }, 4000);
  });

  /* ── Slot bar entrance animation ─────────────────────────── */
  document.querySelectorAll('.er-slot-fill').forEach(function (bar) {
    const target = bar.style.width;
    bar.style.width = '0';
    requestAnimationFrame(function () {
      requestAnimationFrame(function () {
        bar.style.transition = 'width 0.7s cubic-bezier(.4,0,.2,1)';
        bar.style.width = target;
      });
    });
  });

  /* ── Table row reveal on load ─────────────────────────────── */
  const rows = document.querySelectorAll('.er-table tbody tr');
  rows.forEach(function (row, i) {
    row.style.opacity = '0';
    row.style.transform = 'translateY(6px)';
    row.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    row.style.transitionDelay = (i * 35) + 'ms';
    requestAnimationFrame(function () {
      requestAnimationFrame(function () {
        row.style.opacity = '1';
        row.style.transform = 'none';
      });
    });
  });

})();