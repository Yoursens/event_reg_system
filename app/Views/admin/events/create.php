<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Event | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin-events.css') ?>">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= site_url('admin/events') ?>">Manage Events</a>
            <div class="d-flex gap-2">
                <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-outline-light">Dashboard</a>
                <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                    <div><?= esc($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Create Event</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('admin/events') ?>" class="row g-3">
                    <?= csrf_field() ?>

                    <div class="col-md-8">
                        <label class="form-label">Title</label>
                        <input class="form-control" name="title" value="<?= esc(old('title') ?? '') ?>" required>
                    </div>
                  <div class="col-md-4">
    <label class="form-label">Category</label>

    <select class="form-select" name="category_id">
        <option value="">Select Category</option>

        <?php foreach (($categories ?? []) as $cat): ?>
            <option value="<?= (int) $cat['category_id'] ?>">
                <?= esc($cat['name']) ?>
            </option>
        <?php endforeach; ?>

    </select>
</div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"><?= esc(old('description') ?? '') ?></textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control" name="event_date" value="<?= esc(old('event_date') ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Start Time</label>
                        <input type="time" class="form-control" name="start_time" value="<?= esc(old('start_time') ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">End Time</label>
                        <input type="time" class="form-control" name="end_time" value="<?= esc(old('end_time') ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Location</label>
                        <input class="form-control" name="location" value="<?= esc(old('location') ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" min="0" class="form-control" name="capacity" value="<?= esc(old('capacity') ?? '') ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <?php foreach (['scheduled','ongoing','completed','cancelled'] as $s): ?>
                                <option value="<?= esc($s) ?>" <?= ($s === 'scheduled') ? 'selected' : '' ?>><?= esc(ucfirst($s)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Create</button>
                        <a class="btn btn-outline-secondary" href="<?= site_url('admin/events') ?>">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/admin-events.js') ?>"></script>
</body>
</html>

