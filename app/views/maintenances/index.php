<?php ob_start(); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Lịch bảo trì thiết bị</h2>
        <a href="<?= BASE_URL ?>/maintenances/create" class="btn btn-info">+ Lên lịch bảo trì</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-primary">
                <tr>
                    <th>Thiết bị</th>
                    <th>Model</th>
                    <th>Ngày bảo trì</th>
                    <th>Kỹ thuật viên</th>
                    <th>Chi phí</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($maintenances as $m): ?>
                <tr class="<?= $m['status']=='completed'?'table-success':($m['status']=='in_progress'?'table-warning':'') ?>">
                    <td><strong><?= htmlspecialchars($m['asset_tag']) ?></strong></td>
                    <td><?= htmlspecialchars($m['model'] ?? '-') ?></td>
                    <td><?= date('d/m/Y', strtotime($m['maintenance_date'])) ?></td>
                    <td><?= htmlspecialchars($m['technician_name']) ?></td>
                    <td><?= number_format($m['cost']) ?>₫</td>
                    <td>
                        <span class="badge bg-<?= $m['status']=='completed'?'success':($m['status']=='in_progress'?'info':'secondary') ?>">
                            <?= $m['status']=='planned'?'Đã lên lịch':($m['status']=='in_progress'?'Đang thực hiện':'Hoàn thành') ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($m['status']=='planned'): ?>
                            <a href="<?= BASE_URL ?>/maintenances/start?id=<?= $m['id'] ?>" class="btn btn-sm btn-warning">Bắt đầu</a>
                        <?php endif; ?>
                        <?php if ($m['status']=='in_progress'): ?>
                            <a href="<?= BASE_URL ?>/maintenances/complete?id=<?= $m['id'] ?>" class="btn btn-sm btn-success">Hoàn thành</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean(); require '../app/views/layouts/admin.php'; ?>