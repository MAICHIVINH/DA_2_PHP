<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="flex-grow-1" style="max-width: 350px;">
        <form class="d-flex" method="GET" action="<?= BASE_URL ?>/device-types">
            <input type="hidden" name="page" value="1">
            <input type="text" name="search" class="form-control me-2"
                placeholder="Tìm kiếm..."
                value="<?= htmlspecialchars($search ?? '') ?>">
            <button class="btn btn-outline-primary" type="submit">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
        <i class="bi bi-plus-circle"></i> Thêm loại thiết bị
    </button>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th style="width: 60px;" class="text-center">STT</th>
                    <th style="width: 250px;">Tên loại</th>
                    <th>Mô tả</th>
                    <th style="width: 150px;" class="text-center">Số thiết bị</th>
                    <th style="width: 150px;" class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($deviceTypes)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size: 48px;"></i>
                            <p class="mt-2 mb-0">Chưa có loại thiết bị nào</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php
                    $no = ($pagination['current_page'] - 1) * $pagination['per_page'] + 1;
                    foreach ($deviceTypes as $dt):
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($dt['name']) ?></strong>
                            </td>
                            <td>
                                <?php if (!empty($dt['description'])): ?>
                                    <small><?= nl2br(htmlspecialchars($dt['description'])) ?></small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info fs-6">
                                    <?= $dt['device_count'] ?> thiết bị
                                </span>
                            </td>
                            <!-- THAY TOÀN BỘ CỘT "Thao tác" BÊN DƯỚI ĐÂY -->
                            <td class="text-center py-3">
                                <div class="d-flex justify-content-center gap-1">
                                    <!-- NÚT SỬA - NHỎ GỌN -->
                                    <button class="btn btn-warning btn-sm shadow-sm d-flex align-items-center justify-content-center"
                                        data-bs-toggle="modal" data-bs-target="#modalEdit<?= $dt['id'] ?>"
                                        title="Sửa loại thiết bị">
                                        <i class="bi bi-pencil-fill" style="font-size: 0.85rem;"></i>
                                    </button>

                                    <!-- NÚT XÓA - NHỎ GỌN -->
                                    <button class="btn btn-danger btn-sm shadow-sm d-flex align-items-center justify-content-center
                <?= $dt['device_count'] > 0 ? 'disabled opacity-50' : '' ?>"
                                        data-bs-toggle="modal" data-bs-target="#modalDelete<?= $dt['id'] ?>"
                                        title="<?= $dt['device_count'] > 0 ? 'Không thể xóa vì có thiết bị liên quan' : 'Xóa loại thiết bị' ?>"
                                        <?= $dt['device_count'] > 0 ? 'disabled' : '' ?>>
                                        <i class="bi bi-trash-fill" style="font-size: 0.85rem;"></i>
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
        $url = BASE_URL . '/device-types';
        if (!empty($search)) {
            $url .= '?search=' . urlencode($search);
        }
        ?>
        <?= \App\Core\Pagination::render($pagination, $url) ?>
    </div>
</div>

<!-- MODAL THÊM LOẠI THIẾT BỊ -->
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    Thêm loại thiết bị mới
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= BASE_URL ?>/device-types/store">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">
                            Tên loại thiết bị <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" class="form-control"
                            placeholder="VD: Máy tính để bàn" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" class="form-control" rows="3"
                            placeholder="Mô tả về loại thiết bị (không bắt buộc)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Thêm mới
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL SỬA & XÓA -->
<?php if (!empty($deviceTypes)): ?>
    <?php foreach ($deviceTypes as $dt): ?>

        <!-- MODAL SỬA -->
        <div class="modal fade" id="modalEdit<?= $dt['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title">
                            Sửa loại thiết bị
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="<?= BASE_URL ?>/device-types/update">
                        <input type="hidden" name="id" value="<?= $dt['id'] ?>">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">
                                    Tên loại thiết bị <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" class="form-control"
                                    value="<?= htmlspecialchars($dt['name']) ?>" required>
                            </div>
                            <div class="mb-0">
                                <label class="form-label">Mô tả</label>
                                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($dt['description'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Hủy
                            </button>
                            <button type="submit" class="btn btn-warning">
                                Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL XÓA -->
        <div class="modal fade" id="modalDelete<?= $dt['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">
                            Xác nhận xóa loại thiết bị
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-2">
                            <strong>Loại thiết bị:</strong>
                            <?= htmlspecialchars($dt['name']) ?>
                        </p>
                        <p class="mb-3">
                            <strong> Số thiết bị:</strong>
                            <span class="badge bg-info"><?= $dt['device_count'] ?></span>
                        </p>

                        <?php if ($dt['device_count'] > 0): ?>
                            <div class="alert alert-warning mb-3">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                <strong>Cảnh báo:</strong> Loại thiết bị này có <strong><?= $dt['device_count'] ?></strong> thiết bị.
                                Hệ thống sẽ kiểm tra dữ liệu liên quan trước khi xóa.
                            </div>
                        <?php endif; ?>

                        <p class="text-danger fw-bold mb-0">
                            <i class="bi bi-question-circle"></i> Bạn có chắc chắn muốn xóa?
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Hủy
                        </button>
                        <a href="<?= BASE_URL ?>/device-types/delete?id=<?= $dt['id'] ?>" class="btn btn-danger">
                            Xác nhận xóa
                        </a>
                    </div>
                </div>
            </div>
        </div>

    <?php endforeach; ?>
<?php endif; ?>

<?php $content = ob_get_clean();
require '../app/views/layouts/admin.php'; ?>