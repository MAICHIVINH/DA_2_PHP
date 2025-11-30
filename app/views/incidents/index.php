<?php
// app/views/incidents/index.php
ob_start(); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="flex-grow-1" style="max-width: 350px;">
            <form class="d-flex" method="GET" action="<?= BASE_URL ?>/incidents">
                <input type="hidden" name="page" value="1">
                <input type="text" name="search" class="form-control me-2" placeholder="Tìm tiêu đề, mã tài sản, người báo..."
                    value="<?= htmlspecialchars($search ?? '') ?>">
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
        <?php if (in_array($_SESSION['role'], ['admin', 'lecturer', 'student'])): ?>
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalReportIncident">
                + Báo lỗi mới
            </button>

        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>Thiết bị</th>
                    <th>Tiêu đề</th>
                    <th>Mức độ</th>
                    <th>Trạng thái</th>
                    <th>Người báo</th>
                    <th>Kỹ thuật viên</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($incidents as $i): ?>
                    <tr>
                        <td><?= htmlspecialchars($i['asset_tag']) ?></td>
                        <td><?= htmlspecialchars($i['title']) ?></td>
                        <td><span class="badge bg-<?= $i['severity'] == 'high' ? 'danger' : ($i['severity'] == 'medium' ? 'warning' : 'secondary') ?>">
                                <?= ucfirst($i['severity']) ?></span></td>
                        <td><span class="badge bg-<?= $i['status'] == 'resolved' ? 'success' : ($i['status'] == 'in_progress' ? 'info' : 'light') ?>">
                                <?= ucfirst(str_replace('_', ' ', $i['status'])) ?></span></td>
                        <td><?= htmlspecialchars($i['reporter_name']) ?></td>
                        <td><?= $i['technician_name'] ? htmlspecialchars($i['technician_name']) : '-' ?></td>
                        <td class="text-center">
                            <a href="<?= BASE_URL ?>/incidents/show?id=<?= $i['id'] ?>" class="btn btn-sm btn-info" title="Xem chi tiết">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($i['status'] == 'new' && in_array($_SESSION['role'], ['admin', 'technician'])): ?>
                                <a href="<?= BASE_URL ?>/incidents/assign?id=<?= $i['id'] ?>" class="btn btn-sm btn-primary">Nhận xử lý</a>
                            <?php endif; ?>
                            <?php if ($i['status'] == 'in_progress' && in_array($_SESSION['role'], ['admin', 'technician'])): ?>
                                <a href="<?= BASE_URL ?>/incidents/resolve?id=<?= $i['id'] ?>" class="btn btn-sm btn-success">Đã sửa xong</a>
                            <?php endif; ?>
                            <?php if (in_array($_SESSION['role'], ['admin', 'technician'])): ?>
                                <a href="<?= BASE_URL ?>/incidents/delete?id=<?= $i['id'] ?>"
                                    class="btn btn-sm btn-danger"
                                    title="Xóa báo lỗi"
                                    onclick="return confirm('Bạn có chắc muốn xóa báo lỗi \" <?= htmlspecialchars($i['title']) ?>\"?\n\nHành động này không thể hoàn tác!')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-5">
        <?php
        $url = BASE_URL . '/incidents';
        if (!empty($search)) {
            $url .= '?search=' . urlencode($search);
        }
        ?>
        <?= \App\Core\Pagination::render($pagination, $url) ?>
    </div>
</div>
<!-- MODAL BÁO LỖI -->
<div class="modal fade" id="modalReportIncident" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?= BASE_URL ?>/incidents/store">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Báo lỗi thiết bị</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <!-- Chọn thiết bị -->
                        <div class="col-md-6 mb-3">
                            <label>Chọn thiết bị <span class="text-danger">*</span></label>
                            <select name="device_id" class="form-control" required>
                                <option value="">-- Chọn thiết bị --</option>
                                <?php foreach ($devices as $d): ?>
                                    <option value="<?= $d['id'] ?>">
                                        <?= htmlspecialchars($d['asset_tag'] . ' - ' . ($d['model'] ?? 'Chưa có model')) ?>
                                        (<?= $d['room_name'] ?? 'Chưa gắn phòng' ?>) - <?= $d['assigned_slot'] ?? 'Không xác định' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Mức độ lỗi -->
                        <div class="col-md-6 mb-3">
                            <label>Mức độ lỗi <span class="text-danger">*</span></label>
                            <select name="severity" class="form-control" required>
                                <option value="low">Thấp</option>
                                <option value="medium" selected>Trung bình</option>
                                <option value="high">Cao (khẩn cấp)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tiêu đề -->
                    <div class="mb-3">
                        <label>Tiêu đề lỗi <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control"
                            placeholder="VD: Máy không lên nguồn" required>
                    </div>

                    <!-- Mô tả -->
                    <div class="mb-3">
                        <label>Mô tả chi tiết lỗi</label>
                        <textarea name="description" class="form-control" rows="5"
                            placeholder="Mô tả rõ triệu chứng, thời gian xảy ra..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-danger" type="submit">Gửi báo lỗi</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $content = ob_get_clean();
require '../app/views/layouts/admin.php'; ?>