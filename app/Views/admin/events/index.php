<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin-events.css') ?>">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= site_url('admin/dashboard') ?>">Admin Panel</a>
            <div class="d-flex gap-2">
                <a href="<?= site_url('admin/events/new') ?>" class="btn btn-outline-light">New Event</a>
                <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <form method="get" action="<?= site_url('admin/events') ?>" class="row g-2">
                    <div class="col-md-7">
                        <input type="text" name="q" class="form-control" placeholder="Search events..." value="<?= esc($q ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <?php foreach (['scheduled','ongoing','completed','cancelled'] as $s): ?>
                                <option value="<?= esc($s) ?>" <?= ($status ?? '') === $s ? 'selected' : '' ?>><?= esc(ucfirst($s)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Events</span>
                <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/events') ?>">Reset</a>
            </div>
            <div class="card-body">
                <?php if (!$events): ?>
                    <div class="text-muted">No events found.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Registrations</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($events as $event): ?>
                                    <?php
                                        $eventId = (int) $event['event_id'];
                                        $regCount = (int) ($countsByEventId[$eventId] ?? 0);
                                        $capacity = (int) ($event['capacity'] ?? 0);
                                        $full = $capacity > 0 && $regCount >= $capacity;
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= esc($event['title']) ?></div>
                                            <div class="text-muted small"><?= esc($event['location'] ?? '') ?></div>
                                        </td>
                                        <td><?= esc($event['category_name'] ?? '—') ?></td>
                                        <td><?= esc($event['event_date'] ?? '') ?></td>
                                        <td>
                                            <span class="badge bg-secondary"><?= esc($event['status'] ?? '') ?></span>
                                            <?= $full ? '<span class="badge bg-danger ms-1">Full</span>' : '' ?>
                                        </td>
                                        <td class="text-muted small">
                                            <?= $capacity > 0 ? esc($regCount . ' / ' . $capacity) : esc($regCount) ?>
                                        </td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/attendance/list/' . $eventId) ?>">Attendance</a>
                                            <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/events/' . $eventId . '/edit') ?>">Edit</a>
                                            <form method="post" action="<?= site_url('admin/events/' . $eventId) ?>" class="d-inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="_method" value="DELETE">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Delete this event?">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center">
                        <?= isset($pager) && $pager ? $pager->links() : '' ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/admin-events.js') ?>"></script>
</body>
</html>

