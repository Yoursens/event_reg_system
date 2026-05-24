<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin-events.css') ?>">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= site_url('admin/events') ?>">Manage Events</a>
            <div class="d-flex gap-2">
                <a href="<?= site_url('admin/events/' . (int) $event['event_id'] . '/edit') ?>" class="btn btn-outline-light">Edit</a>
                <a href="<?= site_url('admin/attendance/list/' . (int) $event['event_id']) ?>" class="btn btn-outline-light">Attendance</a>
                <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Event Details</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <div class="h4 mb-1"><?= esc($event['title'] ?? '') ?></div>
                        <div class="text-muted"><?= esc($event['description'] ?? '') ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted">Status</div>
                        <div class="mb-2"><span class="badge bg-secondary"><?= esc($event['status'] ?? '') ?></span></div>
                        <div class="small text-muted">Category</div>
                        <div class="mb-2"><?= esc($categoryName ?? '—') ?></div>
                        <div class="small text-muted">Registrations</div>
                        <div class="mb-2"><?= esc((int) ($regCount ?? 0)) ?><?= !empty($event['capacity']) ? (' / ' . esc((int) $event['capacity'])) : '' ?></div>
                    </div>

                    <div class="col-md-4">
                        <div class="small text-muted">Date</div>
                        <div><?= esc($event['event_date'] ?? '') ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted">Time</div>
                        <div><?= esc(($event['start_time'] ?? '') . ' - ' . ($event['end_time'] ?? '')) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted">Location</div>
                        <div><?= esc($event['location'] ?? '') ?></div>
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <a class="btn btn-outline-secondary" href="<?= site_url('admin/events') ?>">Back</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/admin-events.js') ?>"></script>
</body>
</html>

