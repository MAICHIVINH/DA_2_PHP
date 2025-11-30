<?php ob_start(); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="flex-grow-1" style="max-width: 350px;">
            <form class="d-flex" method="GET" action="<?= BASE_URL ?>/maintenances">
                <input type="hidden" name="page" value="1">
                <input type="text" name="search" class="form-control me-2"
                    placeholder="Tìm mã tài sản, kỹ thuật viên..."
                    value="<?= htmlspecialchars($search ?? '') ?>">
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalCreateMaintenance">
            <i class="bi bi-calendar-plus"></i> Lên lịch bảo trì
        </button>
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
                <?php if (empty($maintenances)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            <?= empty($search) ? 'Chưa có lịch bảo trì nào' : 'Không tìm thấy kết quả phù hợp' ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($maintenances as $m): ?>
                        <tr class="<?= $m['status'] == 'completed' ? 'table-success' : ($m['status'] == 'in_progress' ? 'table-warning' : '') ?>">
                            <td><strong><?= htmlspecialchars($m['asset_tag']) ?></strong></td>
                            <td><?= htmlspecialchars($m['model'] ?? '-') ?></td>
                            <td><?= date('d/m/Y', strtotime($m['maintenance_date'])) ?></td>
                            <td><?= htmlspecialchars($m['technician_name']) ?></td>
                            <td><?= number_format($m['cost']) ?>₫</td>
                            <td>
                                <span class="badge bg-<?= $m['status'] == 'completed' ? 'success' : ($m['status'] == 'in_progress' ? 'info' : 'secondary') ?>">
                                    <?php
                                    echo match ($m['status']) {
                                        'planned' => 'Đã lên lịch',
                                        'in_progress' => 'Đang thực hiện',
                                        'completed' => 'Hoàn thành',
                                        default => ucfirst($m['status'])
                                    };
                                    ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group gap-1" role="group">
                                    <?php if ($m['status'] == 'planned'): ?>
                                        <!-- Bắt đầu -->
                                        <a href="<?= BASE_URL ?>/maintenances/start?id=<?= $m['id'] ?>"
                                            class="btn btn-sm btn-info"
                                            title="Bắt đầu bảo trì">
                                            <i class="bi bi-play-circle"></i>
                                        </a>
                                        <!-- Sửa -->
                                        <button class="btn btn-sm btn-warning"
                                            onclick="openEditModal(<?= htmlspecialchars(json_encode($m)) ?>)"
                                            title="Sửa">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    <?php endif; ?>

                                    <?php if ($m['status'] == 'in_progress'): ?>
                                        <!-- Hoàn thành -->
                                        <a href="<?= BASE_URL ?>/maintenances/complete?id=<?= $m['id'] ?>"
                                            class="btn btn-sm btn-success"
                                            title="Hoàn thành">
                                            <i class="bi bi-check-circle"></i>
                                        </a>
                                        <!-- Sửa -->
                                        <button class="btn btn-sm btn-primary"
                                            onclick="openEditModal(<?= htmlspecialchars(json_encode($m)) ?>)"
                                            title="Sửa">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    <?php endif; ?>

                                    <!-- Nút XÓA - Luôn hiển thị cho mọi trạng thái -->
                                    <button class="btn btn-sm btn-danger"
                                        onclick="openDeleteModal(<?= $m['id'] ?>, '<?= htmlspecialchars($m['asset_tag']) ?>', '<?= $m['status'] ?>')"
                                        title="Xóa lịch bảo trì">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        <?php
        $url = BASE_URL . '/maintenances';
        if (!empty($search)) {
            $url .= '?search=' . urlencode($search);
        }
        ?>
        <?= \App\Core\Pagination::render($pagination, $url) ?>
    </div>
</div>

<!-- MODAL THÊM MỚI -->
<div class="modal fade" id="modalCreateMaintenance" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?= BASE_URL ?>/maintenances/store">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                         Lên lịch bảo trì thiết bị
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Thiết bị <span class="text-danger">*</span></label>
                            <select name="device_id" class="form-control" required>
                                <option value="">-- Chọn thiết bị --</option>
                                <?php foreach ($devices as $d): ?>
                                    <option value="<?= $d['id'] ?>">
                                        <?= htmlspecialchars($d['asset_tag'] . ' - ' . ($d['model'] ?? 'Không rõ model')) ?>
                                        (<?= htmlspecialchars($d['room_name'] ?? 'Chưa gắn phòng') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Ngày bảo trì <span class="text-danger">*</span></label>
                            <input type="date" name="maintenance_date" class="form-control" required
                                min="<?= date('Y-m-d') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Ghi chú</label>
                        <textarea name="notes" class="form-control" rows="4"
                            placeholder="Mô tả công việc bảo trì cần thực hiện..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Chi phí dự kiến (VNĐ)</label>
                        <input type="number" name="cost" class="form-control" value="0" min="0">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-info">
                         Lên lịch
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL SỬA -->
<div class="modal fade" id="modalEditMaintenance" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?= BASE_URL ?>/maintenances/update">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                         Sửa lịch bảo trì
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Thiết bị <span class="text-danger">*</span></label>
                            <select name="device_id" id="edit_device_id" class="form-control" required>
                                <option value="">-- Chọn thiết bị --</option>
                                <?php foreach ($devices as $d): ?>
                                    <option value="<?= $d['id'] ?>">
                                        <?= htmlspecialchars($d['asset_tag'] . ' - ' . ($d['model'] ?? 'Không rõ model')) ?>
                                        (<?= htmlspecialchars($d['room_name'] ?? 'Chưa gắn phòng') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Ngày bảo trì <span class="text-danger">*</span></label>
                            <input type="date" name="maintenance_date" id="edit_maintenance_date"
                                class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Ghi chú</label>
                        <textarea name="notes" id="edit_notes" class="form-control" rows="4"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Chi phí dự kiến (VNĐ)</label>
                        <input type="number" name="cost" id="edit_cost" class="form-control" min="0">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Cập nhật
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL XÓA -->
<div class="modal fade" id="modalDeleteMaintenance" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= BASE_URL ?>/maintenances/delete">
                <input type="hidden" name="id" id="delete_id">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        </i> Xác nhận xóa lịch bảo trì
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="bi bi-trash-fill text-danger" style="font-size: 3rem;"></i>
                    </div>

                    <p class="text-center mb-3">
                        Bạn có chắc chắn muốn <strong class="text-danger">XÓA</strong> lịch bảo trì này không?
                    </p>

                    <div class="alert alert-danger">
                        <strong>Thiết bị:</strong> <span id="delete_asset_tag"></span><br>
                        <strong>Trạng thái:</strong> <span id="delete_status_text"></span>
                    </div>

                    <div class="alert alert-warning" id="delete_warning_message">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <strong>Cảnh báo:</strong> <span id="delete_warning_text"></span>
                    </div>

                    <!-- <p class="text-danger fw-bold text-center mb-0">
                        <i class="bi bi-info-circle"></i> Hành động này không thể hoàn tác!
                    </p> -->
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger">
                         Xác nhận xóa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Mở modal sửa
    function openEditModal(maintenance) {
        document.getElementById('edit_id').value = maintenance.id;
        document.getElementById('edit_device_id').value = maintenance.device_id;
        document.getElementById('edit_maintenance_date').value = maintenance.maintenance_date;
        document.getElementById('edit_notes').value = maintenance.notes || '';
        document.getElementById('edit_cost').value = maintenance.cost || 0;

        const modal = new bootstrap.Modal(document.getElementById('modalEditMaintenance'));
        modal.show();
    }

    // Mở modal xóa với thông tin trạng thái
    function openDeleteModal(id, assetTag, status) {
        document.getElementById('delete_id').value = id;
        document.getElementById('delete_asset_tag').textContent = assetTag;

        // Hiển thị trạng thái bằng tiếng Việt
        let statusText = '';
        let warningText = '';

        switch (status) {
            case 'planned':
                statusText = '<span class="badge bg-secondary">Đã lên lịch</span>';
                warningText = 'Lịch bảo trì đang ở trạng thái "Đã lên lịch". Xóa sẽ hủy kế hoạch bảo trì này.';
                break;
            case 'in_progress':
                statusText = '<span class="badge bg-info">Đang thực hiện</span>';
                warningText = 'Lịch bảo trì đang "Đang thực hiện". Xóa sẽ mất tất cả tiến trình hiện tại!';
                break;
            case 'completed':
                statusText = '<span class="badge bg-success">Hoàn thành</span>';
                warningText = 'Lịch bảo trì đã "Hoàn thành". Xóa sẽ mất toàn bộ lịch sử bảo trì này!';
                break;
            default:
                statusText = '<span class="badge bg-secondary">' + status + '</span>';
                warningText = 'Việc xóa lịch bảo trì sẽ không thể hoàn tác.';
        }

        document.getElementById('delete_status_text').innerHTML = statusText;
        document.getElementById('delete_warning_text').textContent = warningText;

        const modal = new bootstrap.Modal(document.getElementById('modalDeleteMaintenance'));
        modal.show();
    }
</script>

<?php $content = ob_get_clean();
require '../app/views/layouts/admin.php'; ?>