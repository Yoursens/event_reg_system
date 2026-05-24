<?php
/**
 * Admin Attendance List View
 * Modern dark-theme redesign — CSS/JS fully separated.
 * Framework: CodeIgniter 4
 */

$registrationCount = is_array($registrations) ? count($registrations) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Attendance — <?= esc($event['title'] ?? 'Event') ?></title>

  <!-- Stylesheet -->
  <link rel="stylesheet" href="<?= base_url('assets/css/admin-attendance.css') ?>">
</head>

<body>

  <!-- ── Navbar ─────────────────────────────────────── -->
  <nav class="er-nav">
    <div class="er-nav__inner">

      <a href="<?= site_url('admin/events') ?>" class="er-brand">
        <span class="er-brand__dot"></span>
        Manage Events
      </a>

      <div class="er-nav__actions">
        <a href="<?= site_url('admin/attendance/report/' . (int)($event['event_id'] ?? 0)) ?>" class="er-btn er-btn--indigo">
          <!-- bar chart icon -->
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/>
            <line x1="6"  y1="20" x2="6"  y2="14"/><line x1="2"  y1="20" x2="22" y2="20"/>
          </svg>
          Report
        </a>
        <a href="<?= site_url('auth/logout') ?>" class="er-btn">
          <!-- logout icon -->
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
          </svg>
          Logout
        </a>
      </div>

    </div>
  </nav>

  <!-- ── Main ───────────────────────────────────────── -->
  <main class="er-page">

    <!-- Flash messages -->
    <?php if ($success = session()->getFlashdata('success')): ?>
      <div class="er-alert er-alert--success" data-auto-dismiss="4000">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
        <?= esc($success) ?>
      </div>
    <?php endif ?>

    <?php if ($error = session()->getFlashdata('error')): ?>
      <div class="er-alert er-alert--error" data-auto-dismiss="5000">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        <?= esc($error) ?>
      </div>
    <?php endif ?>

    <!-- ── Event hero ──────────────────────────────── -->
    <div class="er-hero">
      <p class="er-hero__label">Event</p>
      <h1 class="er-hero__title"><?= esc($event['title'] ?? 'Untitled Event') ?></h1>
      <div class="er-hero__meta">

        <?php if (!empty($event['event_date'])): ?>
        <span class="er-hero__meta-item">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
          <?= esc($event['event_date']) ?>
        </span>
        <?php endif ?>

        <?php if (!empty($event['location'])): ?>
        <span class="er-hero__meta-item">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 1 1 18 0z"/>
            <circle cx="12" cy="10" r="3"/>
          </svg>
          <?= esc($event['location']) ?>
        </span>
        <?php endif ?>

        <span class="er-hero__meta-item">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
          </svg>
          <?= $registrationCount ?> registered
        </span>

      </div>
    </div>

    <!-- ── Attendees table ─────────────────────────── -->
    <div class="er-card">
      <div class="er-card__head">
        <span class="er-card__title">
          <span class="er-card__title-dot"></span>
          Registered Attendees
        </span>
        <span class="er-card__count"><?= $registrationCount ?> total</span>
      </div>

      <?php if (!$registrations || $registrationCount === 0): ?>

        <div class="er-empty">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <line x1="23" y1="11" x2="17" y2="11"/>
          </svg>
          No registrations for this event yet.
        </div>

      <?php else: ?>

        <div class="er-table-wrap">
          <table class="er-table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Date Registered</th>
                <th>Check-in</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($registrations as $reg): ?>
              <?php $fullName = esc($reg['full_name'] ?? $reg['username'] ?? 'Unknown'); ?>
              <tr>
                <td class="er-name"><?= $fullName ?></td>
                <td><span class="er-email"><?= esc($reg['email'] ?? '') ?></span></td>
                <td><span class="er-date"><?= esc($reg['registration_date'] ?? '') ?></span></td>
                <td>
                  <form
                    method="post"
                    action="<?= site_url('admin/attendance/checkIn/' . (int)($reg['registration_id'] ?? 0)) ?>"
                    data-confirm="true"
                    data-name="<?= $fullName ?>"
                  >
                    <?= csrf_field() ?>
                    <button class="er-btn er-btn--accent er-btn--sm" type="submit">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                      Check-in
                    </button>
                  </form>
                </td>
              </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>

      <?php endif ?>
    </div>

  </main>

  <!-- ── Confirm modal overlay ──────────────────────── -->
  <div class="er-overlay" id="er-overlay" role="dialog" aria-modal="true" aria-labelledby="er-modal-title">
    <div class="er-modal">

      <div class="er-modal__icon" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
      </div>

      <h2 class="er-modal__title" id="er-modal-title">Confirm Check-in</h2>
      <p class="er-modal__body">
        Mark <span class="er-modal__name" id="er-modal-name"></span> as checked in to this event?
        This action cannot be undone.
      </p>

      <div class="er-modal__actions">
        <button class="er-btn" id="er-modal-cancel" type="button">Cancel</button>
        <button class="er-btn er-btn--accent" id="er-modal-submit" type="button">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
          Yes, Check-in
        </button>
      </div>

    </div>
  </div>

  <!-- JS -->
  <script src="<?= base_url('assets/js/admin-attendance.js') ?>"></script>

</body>
</html>
