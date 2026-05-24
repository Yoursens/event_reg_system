<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Report | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin-attendance.css') ?>">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= site_url('admin/events') ?>">Manage Events</a>
            <div class="d-flex gap-2">
                <a href="<?= site_url('admin/attendance/list/' . (int) $event['event_id']) ?>" class="btn btn-outline-light">Back to List</a>
                <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="fw-semibold"><?= esc($event['title'] ?? '') ?></div>
                <div class="text-muted small">
                    <?= esc($event['event_date'] ?? '') ?> · <?= esc($event['location'] ?? '') ?>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="card text-white bg-primary shadow-sm">
                    <div class="card-body">
                        <div class="small opacity-75">Total</div>
                        <div class="display-6 fw-semibold"><?= esc($total_count ?? 0) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success shadow-sm">
                    <div class="card-body">
                        <div class="small opacity-75">Present</div>
                        <div class="display-6 fw-semibold"><?= esc($present_count ?? 0) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-secondary shadow-sm">
                    <div class="card-body">
                        <div class="small opacity-75">No Record</div>
                        <div class="display-6 fw-semibold"><?= esc($no_record_count ?? 0) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-danger shadow-sm">
                    <div class="card-body">
                        <div class="small opacity-75">Absent</div>
                        <div class="display-6 fw-semibold"><?= esc($absent_count ?? 0) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Attendance Details</div>
            <div class="card-body">
                <?php if (!$attendance_list): ?>
                    <div class="text-muted">No data.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Registered</th>
                                    <th>Check-in</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($attendance_list as $row): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= esc($row['full_name'] ?? '') ?></td>
                                        <td class="text-muted"><?= esc($row['email'] ?? '') ?></td>
                                        <td class="text-muted small"><?= esc($row['registered_at'] ?? '') ?></td>
                                        <td class="text-muted small"><?= esc($row['check_in'] ?? '—') ?></td>
                                        <td>
                                            <?php if (!empty($row['check_in'])): ?>
                                                <span class="badge bg-success">present</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">not checked-in</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/admin-attendance.js') ?>"></script>
</body>
</html>

