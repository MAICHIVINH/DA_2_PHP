<?php
// app/views/devices/create.php
ob_start(); ?>

<h2 class="mb-4 fw-bold text-primary">Thêm thiết bị mới</h2>

<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-4">

        <form method="POST" action="<?= BASE_URL ?>/devices/store" enctype="multipart/form-data">
            <div class="row g-4">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Mã tài sản (Asset Tag) <span class="text-danger">*</span></label>
                    <input type="text" name="asset_tag" class="form-control form-control-lg" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Serial Number</label>
                    <input type="text" name="serial_number" class="form-control form-control-lg">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tên thiết bị</label>
                    <input type="text" name="model" class="form-control form-control-lg">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Loại thiết bị</label>
                    <select name="device_type_id" class="form-select form-select-lg" required>
                        <option value="">-- Chọn loại thiết bị --</option>
                        <?php
                        $db = \App\Core\Database::getInstance()->getConnection();
                        $types = $db->query("SELECT * FROM device_types")->fetchAll();
                        foreach ($types as $t): ?>
                            <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Phòng (không required) -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Phòng
                    </label>
                    <select name="room_id" class="form-select form-select-lg">
                        <?php
                        $rooms = $db->query("SELECT * FROM rooms ORDER BY name")->fetchAll();
                        foreach ($rooms as $r): ?>
                            <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Vị trí trong phòng <span class="text-muted">(VD: Bàn 5, Tủ rack...)</span>
                    </label>
                    <input type="text" name="assigned_slot" class="form-control form-control-lg"
                        placeholder="Chỉ nhập khi thiết bị đã gắn vào phòng">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Ảnh thiết bị</label>
                    <input type="file" name="photo" class="form-control form-control-lg" accept="image/*">
                    <small class="text-muted">File sẽ tự động upload lên Cloudinary</small>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Ngày mua</label>
                    <input type="date" name="purchase_date" class="form-control form-control-lg"
                        value="<?= $device['purchase_date'] ?? '' ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Hết bảo hành</label>
                    <input type="date" name="warranty_end" class="form-control form-control-lg"
                        value="<?= $device['warranty_end'] ?? '' ?>">
                </div>

            </div>

            <div class="mt-4">
                <label class="form-label fw-semibold">Ghi chú</label>
                <textarea name="notes" class="form-control" rows="3" style="resize: none;"></textarea>
            </div>

            <div class="mt-4 d-flex justify-content-end gap-2">
                <a href="<?= BASE_URL ?>/devices" class="btn btn-outline-secondary btn-lg px-4">Hủy</a>
                <button type="submit" class="btn btn-primary btn-lg px-4">Lưu thiết bị</button>
            </div>

        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require '../app/views/layouts/admin.php';
?>