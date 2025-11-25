<?php ob_start(); ?>

<form method="POST" action="<?= BASE_URL ?>/replacements/store" id="replacementForm">
    <!-- Bước 1: Chọn phòng -->
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <strong>Bước 1:</strong> Chọn phòng cần thay thế thiết bị
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Phòng <span class="text-danger">*</span></label>
                <select name="room_id" id="roomSelect" class="form-control" required>
                    <option value="">-- Chọn phòng --</option>
                    <?php foreach ($rooms as $room): ?>
                        <option value="<?= $room['id'] ?>">
                            <?= htmlspecialchars($room['name']) ?>
                            (<?= htmlspecialchars($room['location']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <!-- Bước 2: Chọn thiết bị cũ -->
    <div class="card mb-3" id="oldDeviceSection" style="display: none;">
        <div class="card-header bg-warning">
            <strong>Bước 2:</strong> Chọn thiết bị cần thay thế (từ phòng đã chọn)
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Thiết bị cũ (sẽ được chuyển về kho) <span class="text-danger">*</span></label>
                <select name="old_device_id" id="oldDeviceSelect" class="form-control" required>
                    <option value="">-- Chọn thiết bị cần thay thế --</option>
                </select>
                <small class="text-muted">Thiết bị này sẽ được chuyển về kho và chuyển trạng thái sang "Bảo trì"</small>
            </div>

            <div id="oldDeviceInfo" class="alert alert-info" style="display: none;">
                <strong>Thông tin thiết bị:</strong>
                <div id="oldDeviceDetails"></div>
            </div>
        </div>
    </div>

    <!-- Bước 3: Chọn thiết bị mới từ kho -->
    <div class="card mb-3" id="newDeviceSection" style="display: none;">
        <div class="card-header bg-success text-white">
            <strong>Bước 3:</strong> Chọn thiết bị mới từ kho
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Thiết bị mới (từ kho) <span class="text-danger">*</span></label>
                <select name="new_device_id" id="newDeviceSelect" class="form-control" required>
                    <option value="">-- Chọn thiết bị mới từ kho --</option>
                    <?php foreach ($warehouseDevices as $device): ?>
                        <option value="<?= $device['id'] ?>">
                            <?= htmlspecialchars($device['asset_tag']) ?> -
                            <?= htmlspecialchars($device['model']) ?>
                            (<?= htmlspecialchars($device['type_name']) ?>) -
                            [<?= $device['device_status'] ?>]
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">Thiết bị này sẽ được lắp vào vị trí của thiết bị cũ</small>
            </div>
        </div>
    </div>

    <!-- Bước 4: Thông tin thay thế -->
    <div class="card mb-3" id="reasonSection" style="display: none;">
        <div class="card-header bg-info text-white">
            <strong>Bước 4:</strong> Thông tin thay thế
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Lý do thay thế <span class="text-danger">*</span></label>
                <textarea name="reason" class="form-control" rows="3" required
                    placeholder="Ví dụ: Thiết bị hỏng, cần nâng cấp, bảo trì định kỳ..."></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Ghi chú thêm</label>
                <textarea name="notes" class="form-control" rows="2"
                    placeholder="Thông tin bổ sung (không bắt buộc)"></textarea>
            </div>
        </div>
    </div>

    <!-- Nút submit -->
    <div id="submitSection" style="display: none;">
        <button type="submit" class="btn btn-danger btn-lg">
            <i class="fas fa-exchange-alt"></i> Thực hiện thay thế
        </button>
        <a href="<?= BASE_URL ?>/replacements" class="btn btn-secondary btn-lg">
            <i class="fas fa-times"></i> Hủy
        </a>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roomSelect = document.getElementById('roomSelect');
        const oldDeviceSelect = document.getElementById('oldDeviceSelect');
        const newDeviceSelect = document.getElementById('newDeviceSelect');

        const oldDeviceSection = document.getElementById('oldDeviceSection');
        const newDeviceSection = document.getElementById('newDeviceSection');
        const reasonSection = document.getElementById('reasonSection');
        const submitSection = document.getElementById('submitSection');

        const oldDeviceInfo = document.getElementById('oldDeviceInfo');
        const oldDeviceDetails = document.getElementById('oldDeviceDetails');

        // Khi chọn phòng
        roomSelect.addEventListener('change', function() {
            const roomId = this.value;

            if (!roomId) {
                oldDeviceSection.style.display = 'none';
                newDeviceSection.style.display = 'none';
                reasonSection.style.display = 'none';
                submitSection.style.display = 'none';
                return;
            }

            // Gọi API lấy danh sách thiết bị trong phòng
            fetch('<?= BASE_URL ?>/replacements/get-devices?room_id=' + roomId)
                .then(response => response.json())
                .then(devices => {
                    oldDeviceSelect.innerHTML = '<option value="">-- Chọn thiết bị cần thay thế --</option>';

                    if (devices.length === 0) {
                        oldDeviceSelect.innerHTML += '<option value="" disabled>Không có thiết bị nào trong phòng này</option>';
                    } else {
                        devices.forEach(device => {
                            const option = document.createElement('option');
                            option.value = device.id;
                            option.textContent = `${device.asset_tag} - ${device.model} (${device.type_name}) - Slot: ${device.assigned_slot || 'N/A'}`;
                            option.dataset.info = JSON.stringify(device);
                            oldDeviceSelect.appendChild(option);
                        });
                    }

                    oldDeviceSection.style.display = 'block';
                    newDeviceSection.style.display = 'none';
                    reasonSection.style.display = 'none';
                    submitSection.style.display = 'none';
                    oldDeviceInfo.style.display = 'none';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Lỗi khi tải danh sách thiết bị!');
                });
        });

        // Khi chọn thiết bị cũ
        oldDeviceSelect.addEventListener('change', function() {
            if (!this.value) {
                newDeviceSection.style.display = 'none';
                reasonSection.style.display = 'none';
                submitSection.style.display = 'none';
                oldDeviceInfo.style.display = 'none';
                return;
            }

            const selectedOption = this.options[this.selectedIndex];
            const deviceInfo = JSON.parse(selectedOption.dataset.info);

            // Hiển thị thông tin thiết bị cũ
            oldDeviceDetails.innerHTML = `
            <ul class="mb-0">
                <li><strong>Mã tài sản:</strong> ${deviceInfo.asset_tag}</li>
                <li><strong>Model:</strong> ${deviceInfo.model}</li>
                <li><strong>Loại:</strong> ${deviceInfo.type_name}</li>
                <li><strong>Vị trí:</strong> ${deviceInfo.assigned_slot || 'Chưa xác định'}</li>
            </ul>
        `;
            oldDeviceInfo.style.display = 'block';

            newDeviceSection.style.display = 'block';
            reasonSection.style.display = 'none';
            submitSection.style.display = 'none';
        });

        // Khi chọn thiết bị mới
        newDeviceSelect.addEventListener('change', function() {
            if (!this.value) {
                reasonSection.style.display = 'none';
                submitSection.style.display = 'none';
                return;
            }

            reasonSection.style.display = 'block';
            submitSection.style.display = 'block';
        });

        // Validation trước khi submit
        document.getElementById('replacementForm').addEventListener('submit', function(e) {
            const oldDevice = oldDeviceSelect.value;
            const newDevice = newDeviceSelect.value;

            if (oldDevice === newDevice) {
                e.preventDefault();
                alert('Không thể chọn cùng một thiết bị để thay thế!');
                return false;
            }
        });
    });
</script>

<?php $content = ob_get_clean();
require '../app/views/layouts/admin.php'; ?>