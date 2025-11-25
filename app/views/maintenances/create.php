<?php ob_start(); ?>
<h2>Lên lịch bảo trì thiết bị</h2>
<form method="POST" action="<?= BASE_URL ?>/maintenances/store">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Thiết bị</label>
            <select name="device_id" class="form-control" required>
                <option value="">-- Chọn thiết bị --</option>
                <?php foreach ($devices as $d): ?>
                    <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['asset_tag'] . ' - ' . ($d['model'] ?? '')) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Ngày bảo trì</label>
            <input type="date" name="maintenance_date" class="form-control" required>
        </div>
    </div>
    <div class="mb-3">
        <label>Ghi chú</label>
        <textarea name="notes" class="form-control" rows="4"></textarea>
    </div>
    <div class="mb-3">
        <label>Chi phí dự kiến (VNĐ)</label>
        <input type="number" name="cost" class="form-control" value="0">
    </div>
    <button type="submit" class="btn btn-info">Lên lịch</button>
    <a href="<?= BASE_URL ?>/maintenances" class="btn btn-secondary">Hủy</a>
</form>
<?php $content = ob_get_clean();
require '../app/views/layouts/admin.php'; ?>