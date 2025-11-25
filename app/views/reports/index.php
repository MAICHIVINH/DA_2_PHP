<?php ob_start(); ?>
<h2>Báo cáo & Export Excel</h2>

<div class="row">
    <div class="col-md-4">
        <div class="card text-center p-4 shadow-sm">
            <h5>Thiết bị</h5>
            <a href="<?= BASE_URL ?>/reports/devices/export" class="btn btn-success mt-3">Export Excel</a>
        </div>
    </div>
    <!-- Có thể thêm Booking, Incident... -->
</div>

<h4 class="mt-5">Lịch sử Import/Export</h4>
<?php
$logs = $db->query("SELECT el.*, u.full_name FROM excel_logs el LEFT JOIN users u ON el.user_id = u.id ORDER BY created_at DESC LIMIT 50")->fetchAll();
?>
<table class="table table-sm table-bordered">
    <thead class="table-light">
        <tr>
            <th>Thời gian</th>
            <th>Người thực hiện</th>
            <th>Hành động</th>
            <th>Đối tượng</th>
            <th>File</th>
            <th>Kết quả</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($logs as $log): ?>
            <tr>
                <td><?= date('d/m/Y H:i', strtotime($log['created_at'])) ?></td>
                <td><?= htmlspecialchars($log['full_name'] ?? 'Unknown') ?></td>
                <td><span class="badge bg-<?= $log['action'] == 'export' ? 'primary' : 'info' ?>"><?= $log['action'] ?></span></td>
                <td><?= $log['entity'] ?></td>
                <td><?= htmlspecialchars($log['filename']) ?></td>
                <td><?= $log['success_count'] ?> thành công / <?= $log['error_count'] ?> lỗi</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php $content = ob_get_clean();
require '../app/views/layouts/admin.php'; ?>