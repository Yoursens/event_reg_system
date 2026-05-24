<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="container">
    <h1 class="mt-4">Attendance for <?= esc($event['title']) ?></h1>

    <div class="card">
        <div class="card-header">
            Attendance List
        </div>
        <div class="card-body">
            <?php if (!empty($attendance)): ?>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User ID</th>
                            <th>Status</th>
                            <th>Check-in Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendance as $item): ?>
                            <tr>
                                <td><?= esc($item['id']) ?></td>
                                <td><?= esc($item['user_id']) ?></td>
                                <td><?= esc($item['status']) ?></td>
                                <td><?= esc($item['check_in_time']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No attendance records found for this event.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
