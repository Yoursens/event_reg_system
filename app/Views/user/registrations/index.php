<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Registrations | Event Reg</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/user-registrations.css') ?>">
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
        <a href="<?= site_url('user/events') ?>" class="er-nav-item">
            <i class="ti ti-calendar-event" aria-hidden="true"></i>
            <span>Browse Events</span>
        </a>
        <a href="<?= site_url('user/registrations') ?>" class="er-nav-item active">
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
        <div class="er-issue-label">Member Record</div>
        <h1 class="er-headline">My <em>Registrations</em></h1>
    </div>
    <div class="er-dateline">
        <?= date('l, F j, Y') ?><br>
        Logged in as <?= esc($user['name'] ?? 'Member') ?>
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

    <!-- ── Stats ── -->
    <?php
        $total     = count($registrations ?? []);
        $confirmed = count(array_filter($registrations ?? [], fn($r) => in_array($r['status'] ?? '', ['confirmed', 'attended'])));
        $pending   = count(array_filter($registrations ?? [], fn($r) => ($r['status'] ?? '') === 'pending'));
    ?>
    <div class="er-stats">
        <div class="er-stat accent-stat">
            <div class="er-stat-icon accent">
                <i class="ti ti-ticket" aria-hidden="true"></i>
            </div>
            <div>
                <div class="er-stat-label">Total Registrations</div>
                <div class="er-stat-val"><?= esc($total) ?></div>
            </div>
        </div>
        <div class="er-stat teal-stat">
            <div class="er-stat-icon teal">
                <i class="ti ti-circle-check" aria-hidden="true"></i>
            </div>
            <div>
                <div class="er-stat-label">Confirmed</div>
                <div class="er-stat-val"><?= esc($confirmed) ?></div>
            </div>
        </div>
        <div class="er-stat gold-stat">
            <div class="er-stat-icon gold">
                <i class="ti ti-clock" aria-hidden="true"></i>
            </div>
            <div>
                <div class="er-stat-label">Pending</div>
                <div class="er-stat-val"><?= esc($pending) ?></div>
            </div>
        </div>
    </div>

    <!-- ── Main Table Area ── -->
    <div class="er-main">
        <div class="er-section-head">
            <h2 class="er-section-title">Registration History</h2>
        </div>

        <?php if (empty($registrations)): ?>
            <div class="er-empty">
                <span class="er-empty-icon">∅</span>
                <p class="er-empty-text">No registrations on record. Browse upcoming events to get started.</p>
                <a href="<?= site_url('user/events') ?>" class="er-empty-cta">
                    <i class="ti ti-calendar-event" aria-hidden="true"></i> Browse Events
                </a>
            </div>
        <?php else: ?>
            <div class="er-table-wrap">
                <table class="er-table" aria-label="My registrations">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Event Date</th>
                            <th>Registered On</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $statusIcons = [
                                'confirmed' => 'ti-circle-check',
                                'pending'   => 'ti-clock',
                                'cancelled' => 'ti-circle-x',
                                'attended'  => 'ti-star',
                            ];
                        ?>
                        <?php foreach ($registrations as $reg): ?>
                            <?php
                                $status = $reg['status'] ?? 'pending';
                                $icon   = $statusIcons[$status] ?? 'ti-circle-check';
                            ?>
                            <tr>
                                <td>
                                    <div class="er-event-title"><?= esc($reg['event_title'] ?? '') ?></div>
                                    <div class="er-event-cat"><?= esc($reg['category_name'] ?? '') ?></div>
                                </td>
                                <td>
                                    <div class="er-date">
                                        <strong><?= esc(date('M j', strtotime($reg['event_date'] ?? 'now'))) ?></strong>
                                        <?= esc(date(', Y', strtotime($reg['event_date'] ?? 'now'))) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="er-date">
                                        <?= esc($reg['registration_date'] ?? '') ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="er-badge <?= esc($status) ?>">
                                        <i class="ti <?= esc($icon) ?>" aria-hidden="true"></i>
                                        <?= esc(ucfirst($status)) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if (!empty($pager)): ?>
                <div class="er-pager" aria-label="Pagination">
                    <?= $pager->links('default', 'default_full') ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div><!-- /.er-main -->

    <!-- ── Sidebar ── -->
    <aside class="er-sidebar" aria-label="Sidebar">

        <div class="er-sidebar-block">
            <span class="er-sidebar-label">Status Guide</span>
            <div class="er-sidebar-body">
                <div class="er-legend">
                    <div class="er-legend-item">
                        <span class="er-badge confirmed"><i class="ti ti-circle-check"></i> Confirmed</span>
                        <span>Your spot is secured</span>
                    </div>
                    <hr class="er-mini-rule">
                    <div class="er-legend-item">
                        <span class="er-badge pending"><i class="ti ti-clock"></i> Pending</span>
                        <span>Awaiting approval</span>
                    </div>
                    <hr class="er-mini-rule">
                    <div class="er-legend-item">
                        <span class="er-badge attended"><i class="ti ti-star"></i> Attended</span>
                        <span>Event completed</span>
                    </div>
                    <hr class="er-mini-rule">
                    <div class="er-legend-item">
                        <span class="er-badge cancelled"><i class="ti ti-circle-x"></i> Cancelled</span>
                        <span>Registration void</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="er-sidebar-block">
            <span class="er-sidebar-label">Quick Note</span>
            <div class="er-sidebar-body">
                <p class="er-pull-quote">Your history, curated.</p>
                <hr class="er-mini-rule">
                <p class="er-tip">
                    <strong>Need to cancel?</strong> Contact the event organiser at least 48 hours before the event date to request a cancellation.
                </p>
            </div>
        </div>

    </aside>

</div><!-- /.er-layout -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/user-registrations.js') ?>"></script>
</body>
</html>