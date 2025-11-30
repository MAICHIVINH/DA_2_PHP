<?php ob_start(); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="flex-grow-1" style="max-width: 350px;">
            <form class="d-flex" method="GET" action="<?= BASE_URL ?>/replacements">
                <input type="hidden" name="page" value="1">
                <input type="text" name="search" class="form-control me-2"
                    placeholder="Tìm mã tài sản, phòng, người thực hiện..."
                    value="<?= htmlspecialchars($search ?? '') ?>">
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#replacementModal">
            <i class="fas fa-exchange-alt"></i> Thay thế thiết bị
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th width="5%">STT</th>
                    <th width="10%">Phòng</th>
                    <th width="15%">Thiết bị cũ</th>
                    <th width="15%">Thiết bị mới</th>
                    <th width="15%">Lý do</th>
                    <th width="10%">Ngày thay</th>
                    <th width="12%">Người thực hiện</th>
                    <th width="8%">Ghi chú</th>
                    <th width="8%">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($replacements)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            <?= empty($search) ? 'Chưa có lịch sử thay thế nào' : 'Không tìm thấy kết quả phù hợp' ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php
                    // ✅ TÍNH STT ĐÚNG THEO TRANG
                    $no = ($pagination['current_page'] - 1) * $pagination['per_page'] + 1;
                    foreach ($replacements as $r):
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <span class="badge bg-secondary">
                                    <?= htmlspecialchars($r['room_name']) ?>
                                </span>
                            </td>
                            <td>
                                <del class="text-danger"><?= htmlspecialchars($r['old_asset_tag']) ?></del>
                                <br>
                                <small class="text-muted"><?= htmlspecialchars($r['old_model']) ?></small>
                            </td>
                            <td>
                                <strong class="text-success"><?= htmlspecialchars($r['new_asset_tag']) ?></strong>
                                <br>
                                <small class="text-muted"><?= htmlspecialchars($r['new_model']) ?></small>
                            </td>
                            <td>
                                <small><?= nl2br(htmlspecialchars($r['reason'])) ?></small>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <?= date('d/m/Y', strtotime($r['replaced_at'])) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($r['replaced_by_name']) ?></td>
                            <td>
                                <?php if (!empty($r['notes'])): ?>
                                    <small><?= htmlspecialchars($r['notes']) ?></small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= BASE_URL ?>/replacements/delete?id=<?= $r['id'] ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Xóa lịch sử thay thế \" <?= htmlspecialchars($r['new_asset_tag']) ?>\"?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        <?php
        $url = BASE_URL . '/replacements';
        if (!empty($search)) {
            $url .= '?search=' . urlencode($search);
        }
        ?>
        <?= \App\Core\Pagination::render($pagination, $url) ?>
    </div>
</div>

<!-- Modal Thay Thế Thiết Bị -->
<div class="modal fade" id="replacementModal" tabindex="-1" aria-labelledby="replacementModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="replacementModalLabel">
                    <i class="fas fa-exchange-alt"></i> Thay thế thiết bị
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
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
                            <strong>Bước 2:</strong> Chọn thiết bị cần thay thế
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Thiết bị cũ <span class="text-danger">*</span></label>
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
                                <label class="form-label">Thiết bị mới <span class="text-danger">*</span></label>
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
                </form>
            </div>
            <div class="modal-footer" id="modalFooter">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" form="replacementForm" class="btn btn-danger" id="submitBtn" style="display: none;">
                    Thay thế
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('replacementModal');
        const roomSelect = document.getElementById('roomSelect');
        const oldDeviceSelect = document.getElementById('oldDeviceSelect');
        const newDeviceSelect = document.getElementById('newDeviceSelect');

        const oldDeviceSection = document.getElementById('oldDeviceSection');
        const newDeviceSection = document.getElementById('newDeviceSection');
        const reasonSection = document.getElementById('reasonSection');
        const submitBtn = document.getElementById('submitBtn');

        const oldDeviceInfo = document.getElementById('oldDeviceInfo');
        const oldDeviceDetails = document.getElementById('oldDeviceDetails');

        // Reset form khi đóng modal
        modal.addEventListener('hidden.bs.modal', function() {
            document.getElementById('replacementForm').reset();
            oldDeviceSection.style.display = 'none';
            newDeviceSection.style.display = 'none';
            reasonSection.style.display = 'none';
            submitBtn.style.display = 'none';
            oldDeviceInfo.style.display = 'none';
            oldDeviceSelect.innerHTML = '<option value="">-- Chọn thiết bị cần thay thế --</option>';
        });

        // Khi chọn phòng
        roomSelect.addEventListener('change', function() {
            const roomId = this.value;

            if (!roomId) {
                oldDeviceSection.style.display = 'none';
                newDeviceSection.style.display = 'none';
                reasonSection.style.display = 'none';
                submitBtn.style.display = 'none';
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
                    submitBtn.style.display = 'none';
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
                submitBtn.style.display = 'none';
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
            submitBtn.style.display = 'none';
        });

        // Khi chọn thiết bị mới
        newDeviceSelect.addEventListener('change', function() {
            if (!this.value) {
                reasonSection.style.display = 'none';
                submitBtn.style.display = 'none';
                return;
            }

            reasonSection.style.display = 'block';
            submitBtn.style.display = 'inline-block';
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

        // Khởi tạo Bootstrap tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

<?php $content = ob_get_clean();
require '../app/views/layouts/admin.php'; ?>