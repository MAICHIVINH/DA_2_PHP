<?php ob_start(); ?>
<h2 class="mb-4">Sửa thiết bị</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/devices/update" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $device['id'] ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Mã tài sản (Asset Tag) <span class="text-danger">*</span></label>
                    <input type="text" name="asset_tag" class="form-control" value="<?= htmlspecialchars($device['asset_tag']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Serial Number</label>
                    <input type="text" name="serial_number" class="form-control" value="<?= htmlspecialchars($device['serial_number'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Model</label>
                    <input type="text" name="model" class="form-control" value="<?= htmlspecialchars($device['model'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Loại thiết bị</label>
                    <select name="device_type_id" class="form-control" required>
                        <option value="">-- Chọn loại --</option>
                        <?php
                        $db = \App\Core\Database::getInstance()->getConnection();
                        $types = $db->query("SELECT * FROM device_types")->fetchAll();
                        foreach ($types as $t): ?>
                            <option value="<?= $t['id'] ?>" <?= ($t['id'] == $device['device_type_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- SỬA LẠI: TÊN FIELD PHẢI LÀ room_id -->
                <div class="col-md-6 mb-3">
                    <label>Phòng</label>
                    <select name="room_id" class="form-control">
                        <option value="">-- Không gắn phòng --</option>
                        <?php
                        $rooms = $db->query("SELECT * FROM rooms")->fetchAll();
                        foreach ($rooms as $r): ?>
                            <option value="<?= $r['id'] ?>" <?= ($r['id'] == $device['room_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($r['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Vị trí trong phòng</label>
                    <input type="text" name="assigned_slot" class="form-control"
                        value="<?= htmlspecialchars($device['assigned_slot'] ?? '') ?>"
                        placeholder="VD: Bàn số 5, Treo trần giữa, Tủ rack 3U...">
                    <small class="text-muted">Mô tả vị trí cụ thể trong phòng</small>
                </div>

                <!-- THÊM MỚI: TRẠNG THÁI THIẾT BỊ -->
                <div class="col-md-6 mb-3">
                    <label>Trạng thái thiết bị</label>
                    <select name="device_status" class="form-control" required>
                        <option value="active" <?= $device['device_status'] === 'active' ? 'selected' : '' ?>>Hoạt động</option>
                        <option value="maintenance" <?= $device['device_status'] === 'maintenance' ? 'selected' : '' ?>>Đang bảo trì</option>
                        <option value="retired" <?= $device['device_status'] === 'retired' ? 'selected' : '' ?>>Đã thanh lý</option>
                        <option value="lost" <?= $device['device_status'] === 'lost' ? 'selected' : '' ?>>Mất</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Ảnh hiện tại</label><br>
                    <?php if ($device['photo_url']): ?>
                        <img src="<?= $device['photo_url'] ?>" alt="Ảnh thiết bị" style="max-width:200px; max-height:150px; object-fit:cover; border-radius:8px; margin-bottom:10px;">
                        <p><small>Thay ảnh mới (nếu muốn):</small></p>
                    <?php else: ?>
                        <p><em>Chưa có ảnh</em></p>
                    <?php endif; ?>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>
                <!-- THÊM VÀO CẢ 2 FILE create.php và edit.php -->
                <div class="col-md-6 mb-3">
                    <label>Ngày mua</label>
                    <input type="date" name="purchase_date" class="form-control"
                        value="<?= $device['purchase_date'] ?? '' ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Hết bảo hành</label>
                    <input type="date" name="warranty_end" class="form-control"
                        value="<?= $device['warranty_end'] ?? '' ?>">
                </div>
            </div>

            <div class="mb-3">
                <label>Ghi chú</label>
                <textarea name="notes" class="form-control" rows="4"><?= htmlspecialchars($device['notes'] ?? '') ?></textarea>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= BASE_URL ?>/devices" class="btn btn-secondary">Hủy</a>
                <button type="submit" class="btn btn-warning">Cập nhật thiết bị</button>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean();
require '../app/views/layouts/admin.php'; ?>