<?php
// app/views/devices/show.php
ob_start(); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Chi tiết thiết bị: <?= htmlspecialchars($device['asset_tag']) ?></h2>
        <a href="<?= BASE_URL ?>/devices" class="btn btn-secondary">Quay lại danh sách</a>
    </div>

    <div class="row">
        <!-- CỘT ẢNH -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <?php if ($device['photo_url']): ?>
                    <img src="<?= $device['photo_url'] ?>" class="img-fluid rounded" alt="Ảnh thiết bị" style="max-height:500px; object-fit:contain;">
                <?php else: ?>
                    <div class="bg-light text-center p-5">
                        <i class="bi bi-pc-display" style="font-size:120px; color:#ccc;"></i>
                        <p class="text-muted mt-3">Chưa có ảnh</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- CỘT THÔNG TIN -->
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Thông tin chi tiết</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Mã tài sản</th>
                            <td><strong><?= htmlspecialchars($device['asset_tag']) ?></strong></td>
                        </tr>
                        <tr>
                            <th>Serial Number</th>
                            <td><?= htmlspecialchars($device['serial_number'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <th>Model</th>
                            <td><?= htmlspecialchars($device['model'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <th>Loại thiết bị</th>
                            <td><?= htmlspecialchars($device['type_name'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <th>Phòng</th>
                            <td><?= htmlspecialchars($device['room_name'] ?? 'Chưa gắn phòng') ?></td>
                        </tr>
                        <tr>
                            <th>Vị trí trong phòng</th>
                            <td><?= htmlspecialchars($device['assigned_slot'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <th>Trạng thái</th>
                            <td>
                                <span class="badge bg-<?= $device['device_status'] === 'active' ? 'success' : ($device['device_status'] === 'maintenance' ? 'warning' : 'danger') ?>">
                                    <?= ucfirst(str_replace('_', ' ', $device['device_status'])) ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Ngày mua</th>
                            <td><?= $device['purchase_date'] ? date('d/m/Y', strtotime($device['purchase_date'])) : '-' ?></td>
                        </tr>
                        <tr>
                            <th>Hết bảo hành</th>
                            <td>
                                <?php if ($device['warranty_end']): ?>
                                    <span class="<?= strtotime($device['warranty_end']) < time() ? 'text-danger' : 'text-success' ?>">
                                        <?= date('d/m/Y', strtotime($device['warranty_end'])) ?>
                                        <?= strtotime($device['warranty_end']) < time() ? ' (Đã hết)' : '' ?>
                                    </span>
                                <?php else: ?>
                                    Chưa có thông tin
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Ghi chú</th>
                            <td><?= nl2br(htmlspecialchars($device['notes'] ?? '-')) ?></td>
                        </tr>
                        <tr>
                            <th>Ngày tạo</th>
                            <td><?= date('d/m/Y H:i', strtotime($device['created_at'])) ?></td>
                        </tr>
                    </table>

                    <!-- NÚT HÀNH ĐỘNG -->
                    <?php if (in_array($_SESSION['role'], ['admin', 'technician'])): ?>
                        <div class="mt-4">
                            <a href="<?= BASE_URL ?>/devices/edit?id=<?= $device['id'] ?>" class="btn btn-warning">Sửa thiết bị</a>
                            <a href="<?= BASE_URL ?>/devices/delete?id=<?= $device['id'] ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Xóa thiết bị này? Không thể khôi phục!')">
                                Xóa thiết bị
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- PHẦN ĐÍNH KÈM FILE / ẢNH + NÚT XÓA -->
    <div class="mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>File đính kèm</h4>
            <?php if (in_array($_SESSION['role'], ['admin', 'technician'])): ?>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                    Thêm file
                </button>
            <?php endif; ?>
        </div>

        <?php
        $attachments = \App\Models\Attachment::getByParent('device', $device['id']);
        if ($attachments): ?>
            <div class="row">
                <?php foreach ($attachments as $a): ?>
                    <div class="col-md-3 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <?php if (strpos($a['mime_type'], 'image/') === 0): ?>
                                <a href="<?= $a['url'] ?>" target="_blank">
                                    <img src="<?= $a['url'] ?>" class="card-img-top" style="height:150px; object-fit:cover;">
                                </a>
                            <?php else: ?>
                                <div class="card-img-top bg-light text-center p-4 d-flex align-items-center justify-content-center" style="height:150px;">
                                    <i class="bi bi-file-earmark-text" style="font-size:60px; color:#6c757d;"></i>
                                </div>
                            <?php endif; ?>

                            <div class="card-body p-2">
                                <small class="text-muted d-block text-truncate" title="<?= htmlspecialchars($a['filename']) ?>">
                                    <?= htmlspecialchars($a['filename']) ?>
                                </small>
                                <small class="text-muted"><?= number_format($a['size'] / 1024, 1) ?> KB</small>
                            </div>

                            <div class="card-footer bg-white p-2 text-center">
                                <div class="btn-group w-100" role="group">
                                    <a href="<?= $a['url'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">Mở</a>

                                    <?php if (in_array($_SESSION['role'], ['admin', 'technician'])): ?>
                                        <a href="<?= BASE_URL ?>/attachments/delete?id=<?= $a['id'] ?>&parent_id=<?= $device['id'] ?>"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Xóa file \" <?= htmlspecialchars($a['filename']) ?>\"? Không thể khôi phục!')">
                                            Xóa
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted">Chưa có file đính kèm</p>
        <?php endif; ?>
    </div>
    <!-- MODAL UPLOAD FILE (chỉ admin/technician thấy) -->
    <?php if (in_array($_SESSION['role'], ['admin', 'technician'])): ?>
        <div class="modal fade" id="uploadModal" tabindex="-1">
            <div class="modal-dialog">
                <form method="POST" action="<?= BASE_URL ?>/attachments/upload" enctype="multipart/form-data">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Thêm file đính kèm</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="parent_type" value="device">
                            <input type="hidden" name="parent_id" value="<?= $device['id'] ?>">
                            <input type="file" name="file" class="form-control" required>
                            <small class="text-muted">Hỗ trợ ảnh, PDF, tài liệu...</small>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-primary">Upload</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
require '../app/views/layouts/admin.php';
?>