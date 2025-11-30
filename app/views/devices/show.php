<?php ob_start(); ?>
<div class="container-fluid px-3 px-md-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            Chi tiết thiết bị: <?= htmlspecialchars($device['asset_tag']) ?>
        </h2>
        <a href="<?= BASE_URL ?>/devices" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <div class="row g-4">
        <!-- ẢNH THIẾT BỊ -->
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <?php if ($device['photo_url']): ?>
                    <img src="<?= $device['photo_url'] ?>" class="img-fluid"
                        style="max-height:500px; object-fit:contain;">
                <?php else: ?>
                    <div class="bg-light text-center p-5">
                        <i class="bi bi-pc-display" style="font-size:120px; color:#ccc;"></i>
                        <p class="text-muted mt-3">Chưa có ảnh</p>
                    </div>
                <?php endif; ?>
            </div>
            <!-- FILE ĐÍNH KÈM -->
            <div class="mt-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-semibold"><i class="bi bi-paperclip me-2"></i>File đính kèm</h4>

                    <?php if (in_array($_SESSION['role'], ['admin', 'technician'])): ?>
                        <button class="btn btn-outline-primary btn-sm rounded-pill px-3"
                            data-bs-toggle="modal" data-bs-target="#uploadModal">
                            <i class="bi bi-cloud-upload me-1"></i> Thêm file
                        </button>
                    <?php endif; ?>
                </div>

                <?php $attachments = \App\Models\Attachment::getByParent($device['id']); ?>

                <?php if ($attachments): ?>
                    <div class="row g-3">
                        <?php foreach ($attachments as $a): ?>
                            <div class="col-md-3">
                                <div class="card border-0 shadow-sm rounded-4 h-100 hover-shadow" style="width: 200px;">
                                    <?php if (strpos($a['mime_type'], 'image/') === 0): ?>
                                        <img src="<?= $a['url'] ?>" class="card-img-top rounded-top-4"
                                            style="height:150px; object-fit:cover;">
                                    <?php else: ?>
                                        <div class="bg-light text-center p-4" style="height:150px;">
                                            <i class="bi bi-file-earmark-text" style="font-size:70px; color:#888;"></i>
                                        </div>
                                    <?php endif; ?>

                                    <div class="card-body p-3">
                                        <div class="text-truncate fw-semibold"><?= htmlspecialchars($a['filename']) ?></div>
                                        <small class="text-muted"><?= number_format($a['size'] / 1024, 1) ?> KB</small>
                                    </div>

                                    <div class="card-footer bg-white p-2 text-center rounded-bottom-4">
                                        <a href="<?= $a['url'] ?>" target="_blank"
                                            class="btn btn-outline-primary btn-sm rounded-pill me-2 px-3">
                                            Mở
                                        </a>

                                        <?php if (in_array($_SESSION['role'], ['admin', 'technician'])): ?>
                                            <a href="<?= BASE_URL ?>/attachments/delete?id=<?= $a['id'] ?>&parent_id=<?= $device['id'] ?>"
                                                onclick="return confirm('Xóa file này?')"
                                                class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                                Xóa
                                            </a>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php else: ?>
                    <p class="text-muted fst-italic">Không có file đính kèm.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- THÔNG TIN THIẾT BỊ -->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-primary text-white py-3 rounded-top-4">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-info-circle me-1"></i> Thông tin chi tiết</h5>
                </div>
                <div class="p-4">

                    <table class="table table-borderless align-middle">
                        <tbody>
                            <tr>
                                <th class="text-muted" width="30%">Mã tài sản</th>
                                <td class="fw-bold"><?= htmlspecialchars($device['asset_tag']) ?></td>
                            </tr>

                            <tr>
                                <th class="text-muted">Serial Number</th>
                                <td><?= htmlspecialchars($device['serial_number'] ?? '-') ?></td>
                            </tr>

                            <tr>
                                <th class="text-muted">Model</th>
                                <td><?= htmlspecialchars($device['model'] ?? '-') ?></td>
                            </tr>

                            <tr>
                                <th class="text-muted">Loại thiết bị</th>
                                <td><?= htmlspecialchars($device['type_name'] ?? '-') ?></td>
                            </tr>

                            <tr>
                                <th class="text-muted">Phòng</th>
                                <td><?= htmlspecialchars($device['room_name'] ?? 'Chưa gắn phòng') ?></td>
                            </tr>

                            <tr>
                                <th class="text-muted">Vị trí</th>
                                <td><?= htmlspecialchars($device['assigned_slot'] ?? '-') ?></td>
                            </tr>

                            <tr>
                                <th class="text-muted">Trạng thái</th>
                                <td>
                                    <?php
                                    $statusColor = [
                                        'active' => 'success',
                                        'maintenance' => 'warning',
                                        'broken' => 'danger'
                                    ];
                                    ?>
                                    <span class="badge bg-<?= $statusColor[$device['device_status']] ?? 'secondary' ?> px-3 py-2 rounded-pill">
                                        <?= ucfirst(str_replace('_', ' ', $device['device_status'])) ?>
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <th class="text-muted">Ngày mua</th>
                                <td><?= $device['purchase_date'] ? date('d/m/Y', strtotime($device['purchase_date'])) : '-' ?></td>
                            </tr>

                            <tr>
                                <th class="text-muted">Hết bảo hành</th>
                                <td>
                                    <?php if ($device['warranty_end']): ?>
                                        <span class="<?= strtotime($device['warranty_end']) < time() ? 'text-danger fw-semibold' : 'text-success' ?>">
                                            <?= date('d/m/Y', strtotime($device['warranty_end'])) ?>
                                            <?= strtotime($device['warranty_end']) < time() ? ' (Đã hết)' : '' ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">Không có dữ liệu</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <tr>
                                <th class="text-muted">Ghi chú</th>
                                <td><?= nl2br(htmlspecialchars($device['notes'] ?? '-')) ?></td>
                            </tr>

                            <tr>
                                <th class="text-muted">Ngày tạo</th>
                                <td><?= date('d/m/Y H:i', strtotime($device['created_at'])) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL UPLOAD -->
    <?php if (in_array($_SESSION['role'], ['admin', 'technician'])): ?>
        <div class="modal fade" id="uploadModal" tabindex="-1">
            <div class="modal-dialog">
                <form method="POST" action="<?= BASE_URL ?>/attachments/upload" enctype="multipart/form-data">
                    <div class="modal-content rounded-4 shadow-lg">
                        <div class="modal-header">
                            <h5 class="modal-title">Thêm hình ảnh đính kèm</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="parent_id" value="<?= $device['id'] ?>">
                            <input type="file" name="file" class="form-control mb-2" required>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                            <button class="btn btn-primary rounded-pill px-4">Upload</button>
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