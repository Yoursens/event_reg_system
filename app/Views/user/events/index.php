<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Events | Event Reg</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/user-events.css') ?>">
</head>
<body>

<!-- ── Masthead ── -->
<nav class="er-masthead" role="navigation" aria-label="Main navigation">
    <div class="er-masthead-left">
        <div class="er-logo-mark">
            <i class="ti ti-ticket" aria-hidden="true"></i>
        </div>
        <div>
            <div class="er-pub-name">Event Registration</div>
            <div class="er-pub-edition">Member Portal</div>
        </div>
    </div>
    <div class="er-masthead-nav">
        <a href="<?= site_url('user/dashboard') ?>" class="er-nav-item">
            <i class="ti ti-layout-grid" aria-hidden="true"></i>
            <span>Dashboard</span>
        </a>
        <a href="<?= site_url('user/events') ?>" class="er-nav-item active">
            <i class="ti ti-calendar-event" aria-hidden="true"></i>
            <span>Browse Events</span>
        </a>
        <a href="<?= site_url('user/registrations') ?>" class="er-nav-item">
            <i class="ti ti-receipt" aria-hidden="true"></i>
            <span>My Registrations</span>
        </a>
        <a href="<?= site_url('auth/logout') ?>" class="er-nav-item logout">
            <i class="ti ti-logout" aria-hidden="true"></i>
            <span>Logout</span>
        </a>
    </div>
</nav>

<!-- ── Page Header ── -->
<div class="er-page-header">
    <div>
        <div class="er-issue-label">Upcoming Programme</div>
        <h1 class="er-headline">Browse <em>Events</em></h1>
    </div>
    <div class="er-dateline">
        <?= date('l, F j, Y') ?><br>
        <?= esc($totalEvents ?? 0) ?> events listed
    </div>
</div>

<!-- ── Flash Messages ── -->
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

<!-- ── Main Layout ── -->
<div class="er-layout">

    <!-- ── Search / Filter Bar ── -->
    <div class="er-search-bar">
        <form method="get" action="<?= site_url('user/events') ?>" class="er-search-form">
            <div class="er-search-inner">
                <i class="ti ti-search" aria-hidden="true"></i>
                <input
                    type="text"
                    name="q"
                    id="search-input"
                    placeholder="Search events by title or description…"
                    value="<?= esc($q ?? '') ?>"
                    aria-label="Search events"
                >
            </div>
            <select name="status" class="er-filter-select" aria-label="Filter by status">
                <option value="">All Status</option>
                <?php foreach (['scheduled', 'ongoing', 'completed', 'cancelled'] as $s): ?>
                    <option value="<?= esc($s) ?>" <?= ($status ?? '') === $s ? 'selected' : '' ?>>
                        <?= esc(ucfirst($s)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="er-filter-btn">
                <i class="ti ti-search" aria-hidden="true"></i> Search
            </button>
            <a href="<?= site_url('user/events') ?>" class="er-reset-btn">
                <i class="ti ti-refresh" aria-hidden="true"></i> Reset
            </a>
        </form>
    </div>

    <!-- ── Events Table ── -->
    <div>
        <div class="er-section-head">
            <h2 class="er-section-title">All Events</h2>
        </div>

        <?php if (empty($events)): ?>
            <div class="er-empty">
                <span class="er-empty-icon">∅</span>
                <p class="er-empty-text">No events found matching your criteria.</p>
            </div>
        <?php else: ?>
            <div class="er-table-wrap">
                <table class="er-table" aria-label="All events">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Slots</th>
                            <th style="text-align:right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $event): ?>
                            <?php
                                $eventId   = (int) $event['event_id'];
                                $capacity  = (int) ($event['capacity'] ?? 0);
                                $regCount  = (int) ($countsByEventId[$eventId] ?? 0);
                                $slotsLeft = max(0, $capacity - $regCount);
                                $pct       = $capacity > 0 ? min(100, (int) round($regCount / max(1, $capacity) * 100)) : 0;
                                $registered = !empty($registeredEventIdLookup[$eventId]);
                                $full       = $capacity > 0 && $regCount >= $capacity;
                                $status     = $event['status'] ?? 'scheduled';

                                if ($pct >= 90)      $fillColor = 'var(--accent)';
                                elseif ($pct >= 60)  $fillColor = 'var(--gold)';
                                else                 $fillColor = 'var(--teal)';
                            ?>
                            <tr>
                                <td>
                                    <div class="er-event-title"><?= esc($event['title']) ?></div>
                                    <div class="er-event-desc"><?= esc($event['description'] ?? '') ?></div>
                                </td>
                                <td>
                                    <span style="font-size:12px;font-weight:400;letter-spacing:0.06em;text-transform:uppercase;color:var(--ink-mid);">
                                        <?= esc($event['category_name'] ?? '—') ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="er-date">
                                        <strong><?= esc(date('M j', strtotime($event['event_date'] ?? 'now'))) ?></strong>
                                        <?= esc(date(', Y', strtotime($event['event_date'] ?? 'now'))) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="er-time">
                                        <?= esc(($event['start_time'] ?? '') . ' – ' . ($event['end_time'] ?? '')) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="er-loc"><?= esc($event['location'] ?? '') ?></span>
                                </td>
                                <td>
                                    <span class="er-badge <?= esc($status) ?>">
                                        <?= esc(ucfirst($status)) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($capacity > 0): ?>
                                        <span class="er-slots"><?= esc($slotsLeft . ' / ' . $capacity) ?></span>
                                        <div class="er-slot-bar"
                                             role="progressbar"
                                             aria-valuenow="<?= $pct ?>"
                                             aria-valuemin="0"
                                             aria-valuemax="100">
                                            <div class="er-slot-fill"
                                                 style="width:<?= $pct ?>%;background:<?= $fillColor ?>">
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <span style="font-size:13px;color:var(--ink-faint);">—</span>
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
                                    <?php elseif (in_array($status, ['cancelled', 'completed'])): ?>
                                        <span style="font-size:13px;color:var(--ink-faint);">—</span>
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
    </div>

</div><!-- /.er-layout -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/user-events.js') ?>"></script>
</body>
</html>