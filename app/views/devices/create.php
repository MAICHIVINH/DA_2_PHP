<?php
// app/views/devices/create.php
ob_start(); ?>
<h2 class="mb-4">Thêm thiết bị mới</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/devices/store" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Mã tài sản (Asset Tag) <span class="text-danger">*</span></label>
                    <input type="text" name="asset_tag" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Serial Number</label>
                    <input type="text" name="serial_number" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Model</label>
                    <input type="text" name="model" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Loại thiết bị</label>
                    <select name="device_type_id" class="form-control" required>
                        <option value="">-- Chọn loại --</option>
                        <?php
                        $db = \App\Core\Database::getInstance()->getConnection();
                        $types = $db->query("SELECT * FROM device_types")->fetchAll();
                        foreach ($types as $t): ?>
                            <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- SỬA LẠI 2 ô này: BỎ required -->
                <div class="col-md-6 mb-3">
                    <label>Phòng <small class="text-muted">(có thể để trống khi nhập kho)</small></label>
                    <select name="room_id" class="form-control">
                        <option value="">-- Chưa gắn phòng --</option>
                        <?php
                        $db = \App\Core\Database::getInstance()->getConnection();
                        $rooms = $db->query("SELECT * FROM rooms ORDER BY name")->fetchAll();
                        foreach ($rooms as $r): ?>
                            <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Vị trí trong phòng <small class="text-muted">(VD: Bàn 5, Tủ rack...)</small></label>
                    <input type="text" name="assigned_slot" class="form-control"
                        placeholder="Chỉ nhập khi đã gắn vào phòng">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Ảnh thiết bị</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    <small class="text-muted">Tự động upload lên Cloudinary</small>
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
                <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-success">Lưu thiết bị</button>
            <a href="<?= BASE_URL ?>/devices" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require '../app/views/layouts/admin.php';
?>