<?php
/**
 * Admin Dashboard View
 * Brutalist theme — CSS/JS fully separated.
 * Framework: CodeIgniter 4
 *
 * Required assets:
 *   assets/css/admin-dashboard.css
 *   assets/js/admin-dashboard.js
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard · EventAdmin</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/admin-dashboard.css') ?>">
</head>

<body>

  <!-- ── Navigation ───────────────────────────────────── -->
  <nav class="er-nav">
    <div class="er-nav__inner">

      <a href="<?= site_url('admin/dashboard') ?>" class="er-brand">
        <span class="er-brand__dot"></span>
        EventAdmin
      </a>

      <div class="er-nav__actions">

        <a href="<?= site_url('admin/events') ?>" class="er-btn">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
          Manage Events
        </a>

        <!-- REST API button — scrolls to card and opens explorer -->
        <button class="er-btn api-explorer-toggle"
                onclick="document.getElementById('api-reference').scrollIntoView({behavior:'smooth'});apiExplorerOpen();">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="16 18 22 12 16 6"/>
            <polyline points="8 6 2 12 8 18"/>
          </svg>
          REST API
        </button>

        <a href="<?= site_url('auth/logout') ?>" class="er-btn">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
          </svg>
          Logout
        </a>

      </div>
    </div>
  </nav>

  <!-- ── Page body ─────────────────────────────────────── -->
  <main class="er-page">

    <!-- Flash messages -->
    <?php if ($success = session()->getFlashdata('success')): ?>
      <div class="er-alert er-alert--success" data-auto-dismiss="4000">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
        <?= esc($success) ?>
      </div>
    <?php endif ?>

    <?php if ($error = session()->getFlashdata('error')): ?>
      <div class="er-alert er-alert--error" data-auto-dismiss="5000">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"/>
          <line x1="15" y1="9" x2="9" y2="15"/>
          <line x1="9" y1="9" x2="15" y2="15"/>
        </svg>
        <?= esc($error) ?>
      </div>
    <?php endif ?>

    <!-- Page header -->
    <header class="er-page__header">
      <h1 class="er-page__title">Dashboard</h1>
      <p class="er-page__subtitle">Welcome back, <?= esc($username) ?> — here's what's happening.</p>
    </header>

    <!-- ── Stat cards ──────────────────────────────────── -->
    <div class="er-stats">

      <div class="er-stat er-stat--events">
        <div class="er-stat__icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
        </div>
        <p class="er-stat__label">Total Events</p>
        <p class="er-stat__value" data-target="<?= (int) $total_events ?>">0</p>
      </div>

      <div class="er-stat er-stat--regs">
        <div class="er-stat__icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
          </svg>
        </div>
        <p class="er-stat__label">Registrations</p>
        <p class="er-stat__value" data-target="<?= (int) $total_registrations ?>">0</p>
      </div>

      <div class="er-stat er-stat--users">
        <div class="er-stat__icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
            <circle cx="12" cy="7" r="4"/>
          </svg>
        </div>
        <p class="er-stat__label">Total Users</p>
        <p class="er-stat__value" data-target="<?= (int) $total_users ?>">0</p>
      </div>

      <div class="er-stat er-stat--categories">
        <div class="er-stat__icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 3h7v7H3z"/>
            <path d="M14 3h7v7h-7z"/>
            <path d="M3 14h7v7H3z"/>
            <path d="M14 14h7v7h-7z"/>
          </svg>
        </div>
        <p class="er-stat__label">Categories</p>
        <p class="er-stat__value" data-target="<?= (int) $total_categories ?>">0</p>
      </div>

    </div><!-- /stats -->


    <!-- ── Registration Status Summary ─────────────────── -->
    <div class="er-card" style="margin-bottom:14px;">
      <div class="er-card__head">
        <span class="er-card__title">
          <span class="er-card__title-dot"></span>
          Registration Status
        </span>
      </div>
      <div class="er-reg-status">
        <div class="er-reg-status__item er-reg-status__item--confirmed">
          <p class="er-reg-status__count"><?= (int) $confirmed_registrations ?></p>
          <p class="er-reg-status__label">Confirmed</p>
        </div>
        <div class="er-reg-status__item er-reg-status__item--pending">
          <p class="er-reg-status__count"><?= (int) $pending_registrations ?></p>
          <p class="er-reg-status__label">Pending</p>
        </div>
        <div class="er-reg-status__item er-reg-status__item--cancelled">
          <p class="er-reg-status__count"><?= (int) $cancelled_registrations ?></p>
          <p class="er-reg-status__label">Cancelled</p>
        </div>
      </div>
    </div>


    <!-- ── Recent Registrations ─────────────────────────── -->
    <div class="er-card" style="margin-bottom:14px;">
      <div class="er-card__head">
        <span class="er-card__title">
          <span class="er-card__title-dot"></span>
          Recent Activity
        </span>
        <span class="er-card__meta"><?= count($recent_registrations) ?> entries</span>
      </div>

      <div class="er-table-wrap">
        <table class="er-table">
          <thead>
            <tr>
              <th>User</th>
              <th>Event</th>
              <th>Date</th>
              <th>Status</th>
              <th>Attendance</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recent_registrations as $reg): ?>
            <tr>

              <!-- User -->
              <td>
                <span><?= esc($reg['username'] ?? '#' . $reg['user_id']) ?></span>
                <?php if (!empty($reg['email'])): ?>
                  <br><span class="er-table__date"><?= esc($reg['email']) ?></span>
                <?php endif ?>
              </td>

              <!-- Event -->
              <td>
                <span><?= esc($reg['event_title'] ?? '#' . $reg['event_id']) ?></span>
              </td>

              <!-- Date -->
              <td>
                <span class="er-table__date"><?= esc($reg['registration_date'] ?? $reg['registered_at'] ?? 'N/A') ?></span>
              </td>

              <!-- Status -->
              <td>
                <?php
                  $sc = match($reg['status'] ?? '') {
                    'confirmed'  => 'success',
                    'pending'    => 'warning',
                    'cancelled'  => 'error',
                    'registered' => 'success',
                    default      => 'warning'
                  };
                ?>
                <span class="er-badge er-badge--<?= $sc ?>"><?= esc($reg['status'] ?? '—') ?></span>
              </td>

              <!-- Action -->
              <td>
                <a href="<?= site_url('admin/attendance/list/' . (int) $reg['event_id']) ?>"
                   class="er-btn er-btn--sm er-btn--accent">
                  Open
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"/>
                  </svg>
                </a>
              </td>

            </tr>
            <?php endforeach ?>
            <?php if (empty($recent_registrations)): ?>
            <tr>
              <td colspan="5" class="er-table__empty">No registrations yet.</td>
            </tr>
            <?php endif ?>
          </tbody>
        </table>
      </div>
    </div>


    <!-- ── Upcoming Events ──────────────────────────────── -->
    <div class="er-card" style="margin-bottom:14px;">
      <div class="er-card__head">
        <span class="er-card__title">
          <span class="er-card__title-dot er-card__title-dot--green"></span>
          Upcoming Events
        </span>
        <a href="<?= site_url('admin/events') ?>" class="er-btn er-btn--sm">View All</a>
      </div>

      <div class="er-table-wrap">
        <table class="er-table">
          <thead>
            <tr>
              <th>Title</th>
              <th>Category</th>
              <th>Date</th>
              <th>Location</th>
              <th>Capacity</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($upcoming_events as $event): ?>
            <tr>
              <td><?= esc($event['title']) ?></td>
              <td><span class="er-table__date"><?= esc($event['category_name'] ?? 'N/A') ?></span></td>
              <td><span class="er-table__date"><?= esc($event['event_date']) ?></span></td>
              <td><?= esc($event['location'] ?? '—') ?></td>
              <td><?= (int) $event['capacity'] ?></td>
              <td>
                <?php
                  $ec = match($event['status'] ?? '') {
                    'active', 'scheduled', 'ongoing' => 'success',
                    'cancelled'                       => 'error',
                    'completed'                       => 'warning',
                    default                           => 'success'
                  };
                ?>
                <span class="er-badge er-badge--<?= $ec ?>"><?= esc($event['status']) ?></span>
              </td>
            </tr>
            <?php endforeach ?>
            <?php if (empty($upcoming_events)): ?>
            <tr>
              <td colspan="6" class="er-table__empty">No upcoming events.</td>
            </tr>
            <?php endif ?>
          </tbody>
        </table>
      </div>
    </div>


    <!-- ── REST API Explorer ─────────────────────────────── -->
    <div class="er-card" id="api-reference" style="margin-bottom:14px;">

      <div class="er-card__head">
        <span class="er-card__title">
          <span class="er-card__title-dot er-card__title-dot--purple"></span>
          REST API Reference
        </span>
        <div class="er-card__head-actions">
          <span class="er-card__meta">Base: <code>/api/v1</code></span>
          <button id="apiToggleBtn" class="er-btn er-btn--sm api-explorer-toggle"
                  onclick="apiExplorerToggle()">
            <svg id="apiToggleIcon" width="13" height="13" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="6 9 12 15 18 9"/>
            </svg>
            <span id="apiToggleLabel">Show Explorer</span>
          </button>
        </div>
      </div>

      <div id="apiExplorerBody" style="display:none;">
        <div class="api-tabs" id="apiTabs"></div>
        <div class="api-ep-list" id="apiEpList"></div>
      </div>

    </div><!-- /api-reference -->

  </main>

  <script src="<?= base_url('assets/js/admin-dashboard.js') ?>"></script>

</body>
</html>