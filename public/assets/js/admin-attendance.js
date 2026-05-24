/**
 * admin-attendance.js
 * Custom confirm modal + alert auto-dismiss + row entrance animation.
 */
(function () {
  'use strict';

  /* ── Elements ─────────────────────────────────────── */
  const overlay   = document.getElementById('er-overlay');
  const modalName = document.getElementById('er-modal-name');
  const btnCancel = document.getElementById('er-modal-cancel');
  const btnSubmit = document.getElementById('er-modal-submit');

  let pendingForm = null;

  /* ── Confirm modal ────────────────────────────────── */
  function openModal(form) {
    pendingForm = form;
    const name = form.dataset.name || 'this attendee';
    if (modalName) modalName.textContent = name;
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    pendingForm = null;
    overlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      // If the modal is missing, fallback to simple confirm.
      if (!overlay || !btnSubmit || !btnCancel) {
        const who = form.dataset.name || 'this attendee';
        if (window.confirm(`Check in ${who}?`)) form.submit();
        return;
      }

      openModal(form);
    });
  });

  if (btnCancel) btnCancel.addEventListener('click', closeModal);

  if (btnSubmit) {
    btnSubmit.addEventListener('click', function () {
      if (pendingForm) {
        pendingForm.submit();
      }
      closeModal();
    });
  }

  // close on backdrop click
  if (overlay) {
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) closeModal();
    });
  }

  // close on Escape
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeModal();
  });

  /* ── Alert auto-dismiss ───────────────────────────── */
  document.querySelectorAll('.er-alert[data-auto-dismiss]').forEach(function (el) {
    var delay = parseInt(el.dataset.autoDismiss, 10) || 4000;
    setTimeout(function () {
      el.style.transition = 'opacity .4s ease, transform .4s ease';
      el.style.opacity = '0';
      el.style.transform = 'translateY(-6px)';
      setTimeout(function () { el.remove(); }, 420);
    }, delay);
  });

  /* ── Staggered row entrance ───────────────────────── */
  document.querySelectorAll('.er-table tbody tr').forEach(function (row, i) {
    row.style.opacity = '0';
    row.style.transform = 'translateX(-8px)';
    row.style.transition = 'opacity .24s ease, transform .24s ease';
    setTimeout(function () {
      row.style.opacity = '1';
      row.style.transform = 'translateX(0)';
    }, 200 + i * 50);
  });

})();
