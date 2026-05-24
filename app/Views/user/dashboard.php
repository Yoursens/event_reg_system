<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — Event Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap">
  <link rel="stylesheet" href="<?= base_url('assets/css/user-dashboard.css') ?>">
</head>
<body>

<!-- ══════════════════════════════════════════════════════════
     MASTHEAD / NAVBAR
     ══════════════════════════════════════════════════════════ -->
<nav class="er-masthead" role="navigation" aria-label="Main navigation">

  <div class="er-masthead-left">
    <div class="er-logo-mark">
      <i class="ti ti-calendar-event" aria-hidden="true"></i>
    </div>
    <div>
      <div class="er-pub-name">Event Reg</div>
      <div class="er-pub-edition">Member Dashboard</div>
    </div>
  </div>

  <div class="er-masthead-nav">
    <a href="<?= site_url('user/events') ?>" class="er-nav-item">
      <i class="ti ti-layout-grid" aria-hidden="true"></i>
      <span>Browse</span>
    </a>
    <a href="<?= site_url('user/registrations') ?>" class="er-nav-item">
      <i class="ti ti-ticket" aria-hidden="true"></i>
      <span>My Registrations</span>
    </a>
    <a href="<?= site_url('auth/logout') ?>" class="er-nav-item logout">
      <i class="ti ti-logout" aria-hidden="true"></i>
      <span>Logout</span>
    </a>
  </div>

</nav>

<!-- ══════════════════════════════════════════════════════════
     PAGE HEADER
     ══════════════════════════════════════════════════════════ -->
<header class="er-page-header">
  <div>
    <div class="er-issue-label">Welcome back</div>
    <h1 class="er-headline">
      <?= esc(session()->get('username') ?? 'User') ?>'s<br>
      <em>Event</em> Feed
    </h1>
  </div>
  <div class="er-dateline">
    <?= date('l, F j, Y') ?><br>
    Event Registration
  </div>
</header>

<!-- ══════════════════════════════════════════════════════════
     FLASH MESSAGES
     ══════════════════════════════════════════════════════════ -->
<div class="er-flash-zone">
  <?php if (session()->getFlashdata('success')): ?>
    <div class="er-flash success" role="alert">
      <i class="ti ti-circle-check" aria-hidden="true"></i>
      <?= esc(session()->getFlashdata('success')) ?>
    </div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="er-flash error" role="alert">
      <i class="ti ti-alert-circle" aria-hidden="true"></i>
      <?= esc(session()->getFlashdata('error')) ?>
    </div>
  <?php endif; ?>
</div>

<!-- ══════════════════════════════════════════════════════════
     MAIN LAYOUT
     ══════════════════════════════════════════════════════════ -->
<main class="er-layout">

  <!-- ── Stat Cards ──────────────────────────────────────── -->
  <div class="er-stats">

    <div class="er-stat">
      <div class="er-stat-icon accent">
        <i class="ti ti-calendar-event" aria-hidden="true"></i>
      </div>
      <div>
        <div class="er-stat-label">Upcoming Events</div>
        <div class="er-stat-val"><?= esc($upcomingEventCount ?? 0) ?></div>
      </div>
    </div>

    <div class="er-stat">
      <div class="er-stat-icon teal">
        <i class="ti ti-ticket" aria-hidden="true"></i>
      </div>
      <div>
        <div class="er-stat-label">My Registrations</div>
        <div class="er-stat-val"><?= esc($myRegistrationCount ?? 0) ?></div>
      </div>
    </div>

  </div><!-- /.er-stats -->

  <!-- ── Search / Filter Bar ─────────────────────────────── -->
  <div class="er-search-bar">
    <form method="get" action="<?= site_url('user/dashboard') ?>" class="er-search-form">

      <div class="er-search-inner">
        <i class="ti ti-search" aria-hidden="true"></i>
        <input
          type="text"
          name="q"
          id="search-input"
          placeholder="Search events… (press / to focus)"
          value="<?= esc($q ?? '') ?>"
          aria-label="Search events"
        >
      </div>

      <select name="status" class="er-filter-select" aria-label="Filter by status">
        <?php foreach (['scheduled', 'ongoing', 'completed', 'cancelled'] as $s): ?>
          <option value="<?= esc($s) ?>" <?= ($status ?? 'scheduled') === $s ? 'selected' : '' ?>>
            <?= esc(ucfirst($s)) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <button type="submit" class="er-filter-btn">
        <i class="ti ti-adjustments-horizontal" aria-hidden="true"></i> Filter
      </button>

    </form>
  </div><!-- /.er-search-bar -->

  <!-- ── Events Section ──────────────────────────────────── -->
  <section class="er-events-section" aria-label="Events list">

    <div class="er-section-head">
      <h2 class="er-section-title">Events</h2>
      <a href="<?= site_url('user/events') ?>" class="er-view-all">
        View all <i class="ti ti-arrow-right" aria-hidden="true"></i>
      </a>
    </div>

    <?php if (empty($events)): ?>
      <div class="er-empty">
        <span class="er-empty-icon">—</span>
        <p class="er-empty-text">No events found matching your criteria.</p>
      </div>
    <?php else: ?>

      <div class="er-table-wrap">
        <table class="er-table" aria-label="Events">
          <thead>
            <tr>
              <th>Event</th>
              <th>Date</th>
              <th>Location</th>
              <th>Capacity</th>
              <th style="text-align:right">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($events as $event):
              $eventId   = (int) $event['event_id'];
              $capacity  = (int) ($event['capacity'] ?? 0);
              $regCount  = (int) ($countsByEventId[$eventId] ?? 0);
              $slotsLeft = max(0, $capacity - $regCount);
              $pct       = $capacity > 0 ? min(100, (int) round($regCount / $capacity * 100)) : 0;
              $registered = !empty($registeredEventIdLookup[$eventId]);
              $full       = $capacity > 0 && $regCount >= $capacity;

              if ($pct >= 90)     $fillColor = '#E24B4A';
              elseif ($pct >= 60) $fillColor = '#B08D3A';
              else                $fillColor = '#1A6E6E';
            ?>
            <tr>

              <td>
                <div class="er-event-title"><?= esc($event['title']) ?></div>
                <div class="er-event-cat"><?= esc($event['category_name'] ?? '') ?></div>
              </td>

              <td>
                <span class="er-date"><?= esc($event['event_date'] ?? '') ?></span>
              </td>

              <td>
                <span class="er-loc"><?= esc($event['location'] ?? '') ?></span>
              </td>

              <td>
                <?php if ($capacity > 0): ?>
                  <span class="er-slots"><?= esc($slotsLeft . ' / ' . $capacity . ' left') ?></span>
                  <div class="er-slot-bar" role="progressbar"
                       aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                    <div class="er-slot-fill"
                         style="width:<?= $pct ?>%;background:<?= $fillColor ?>"></div>
                  </div>
                <?php else: ?>
                  <span class="er-slots">—</span>
                <?php endif; ?>
              </td>

              <td style="text-align:right">
                <?php if ($registered): ?>
                  <span class="er-badge registered">
                    <i class="ti ti-check" aria-hidden="true"></i> Registered
                  </span>
                <?php elseif ($full): ?>
                  <span class="er-badge full">
                    <i class="ti ti-x" aria-hidden="true"></i> Full
                  </span>
                <?php else: ?>
                  <form method="post"
                        action="<?= site_url('user/events/register/' . $eventId) ?>"
                        class="er-reg-form d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="er-reg-btn">
                      <i class="ti ti-plus" aria-hidden="true"></i> Register
                    </button>
                  </form>
                <?php endif; ?>
              </td>

            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <?php if ($pager): ?>
        <div class="er-pager" aria-label="Pagination">
          <?= $pager->links('default', 'default_full') ?>
        </div>
      <?php endif; ?>

    <?php endif; ?>

  </section><!-- /.er-events-section -->

  <!-- ── Sidebar ─────────────────────────────────────────── -->
  <aside class="er-sidebar" aria-label="Sidebar">

    <div class="er-sidebar-block">
      <span class="er-sidebar-label">Editor's Note</span>
      <div class="er-sidebar-body">
        <p class="er-pull-quote">
          Every event is a story waiting to be told.
        </p>
        <hr class="er-mini-rule">
        <p class="er-tip">
          <strong>Pro tip:</strong> Press <strong>/</strong> anywhere on the page to jump
          straight to the search bar.
        </p>
      </div>
    </div>

    <div class="er-sidebar-block">
      <span class="er-sidebar-label">Quick Links</span>
      <div class="er-sidebar-body" style="padding:.75rem 1.25rem;display:flex;flex-direction:column;gap:.5rem;">
        <a href="<?= site_url('user/events') ?>"
           style="font-size:13px;font-weight:400;color:var(--ink);text-decoration:none;display:flex;align-items:center;gap:6px;padding:6px 0;border-bottom:1px solid var(--rule);">
          <i class="ti ti-layout-grid" style="color:var(--accent)"></i> Browse All Events
        </a>
        <a href="<?= site_url('user/registrations') ?>"
           style="font-size:13px;font-weight:400;color:var(--ink);text-decoration:none;display:flex;align-items:center;gap:6px;padding:6px 0;border-bottom:1px solid var(--rule);">
          <i class="ti ti-ticket" style="color:var(--teal)"></i> My Registrations
        </a>
        <a href="<?= site_url('user/api-explorer') ?>"
           style="font-size:13px;font-weight:400;color:var(--ink);text-decoration:none;display:flex;align-items:center;gap:6px;padding:6px 0;">
          <i class="ti ti-api" style="color:var(--gold)"></i> REST API Reference
        </a>
      </div>
    </div>

  </aside><!-- /.er-sidebar -->

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/user-dashboard.js') ?>"></script>
</body>
</html>