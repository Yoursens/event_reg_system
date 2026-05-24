/**
 * user-registrations.js — My Registrations · Magazine Edition
 * Consistent with user-dashboard.js animation patterns
 */
(function () {
  'use strict';

  /* ── Flash messages: auto-dismiss after 4 s ──────────────── */
  document.querySelectorAll('.er-flash').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
      el.style.opacity = '0';
      el.style.transform = 'translateX(-8px)';
      setTimeout(function () { el.remove(); }, 420);
    }, 4000);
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

  /* ── Stat values: count-up animation ─────────────────────── */
  document.querySelectorAll('.er-stat-val').forEach(function (el) {
    const target = parseInt(el.textContent.trim(), 10);
    if (isNaN(target) || target === 0) return;
    el.textContent = '0';
    const duration = 600;
    const start = performance.now();
    function tick(now) {
      const elapsed = now - start;
      const progress = Math.min(elapsed / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.round(eased * target);
      if (progress < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  });

  /* ── Badge entrance: subtle pop ──────────────────────────── */
  document.querySelectorAll('.er-badge').forEach(function (badge, i) {
    badge.style.opacity = '0';
    badge.style.transform = 'scale(0.85)';
    badge.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
    badge.style.transitionDelay = (80 + i * 30) + 'ms';
    requestAnimationFrame(function () {
      requestAnimationFrame(function () {
        badge.style.opacity = '1';
        badge.style.transform = 'scale(1)';
      });
    });
  });

})();