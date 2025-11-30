<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Lịch Sử Import/Export Excel</h2>
    <div>
        <a href="<?= BASE_URL ?>/reports/devices/export" class="btn btn-success">
            <i class="fa-solid fa-download me-2"></i>Export Thiết Bị
        </a>
        <a href="<?= BASE_URL ?>/reports/import-devices" class="btn btn-primary">
            <i class="fa-solid fa-upload me-2"></i>Import Thiết Bị
        </a>
    </div>
</div>

<!-- Thống kê tổng quan -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-primary text-white">
            <div class="card-body text-center">
                <i class="fa-solid fa-list-check mb-2"></i>
                <h3 class="mb-0"><?= number_format($stats['total_operations'] ?? 0) ?></h3>
                <small>Tổng thao tác</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-info text-white">
            <div class="card-body text-center">
                <i class="fa-solid fa-file-import mb-2"></i>
                <h3 class="mb-0"><?= number_format($stats['total_imports'] ?? 0) ?></h3>
                <small>Import</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-warning text-white">
            <div class="card-body text-center">
                <i class="fa-solid fa-file-export mb-2"></i>
                <h3 class="mb-0"><?= number_format($stats['total_exports'] ?? 0) ?></h3>
                <small>Export</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-success text-white">
            <div class="card-body text-center">
                <i class="fa-solid fa-check-circle mb-2"></i>
                <h3 class="mb-0"><?= number_format($stats['total_success'] ?? 0) ?></h3>
                <small>Thành công</small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($logs)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fa-solid fa-inbox fa-3x mb-3"></i>
                <p>Chưa có lịch sử import/export nào</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="12%">Thời gian</th>
                            <th width="15%">Người thực hiện</th>
                            <th width="10%">Hành động</th>
                            <th width="20%">File</th>
                            <th width="10%" class="text-center">Tổng dòng</th>
                            <th width="10%" class="text-center">Thành công</th>
                            <th width="10%" class="text-center">Lỗi</th>
                            <th width="8%" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?= $log['id'] ?></td>
                                <td>
                                    <small>
                                        <?= date('d/m/Y', strtotime($log['created_at'])) ?><br>
                                        <span class="text-muted"><?= date('H:i:s', strtotime($log['created_at'])) ?></span>
                                    </small>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($log['full_name'] ?? 'Unknown') ?></strong><br>
                                    <small class="text-muted">@<?= htmlspecialchars($log['username'] ?? 'N/A') ?></small>
                                </td>
                                <td>
                                    <?php if ($log['action'] === 'import'): ?>
                                        <span class="badge bg-primary fs-6">
                                            <i class="fa-solid fa-file-import me-1 fs-6"></i>Import
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-info fs-6">
                                            <i class="fa-solid fa-file-export me-1 fs-6"></i>Export
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <i class="fa-solid fa-file-excel text-success me-1 fs-6"></i>
                                    <small><?= htmlspecialchars($log['filename']) ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary"><?= number_format($log['row_count']) ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success"><?= number_format($log['success_count']) ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if ($log['error_count'] > 0): ?>
                                        <span class="badge bg-danger"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="left"
                                            title="<?= htmlspecialchars($log['errors_text']) ?>">
                                            <?= number_format($log['error_count']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark">0</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-danger"
                                        onclick="openDeleteModal(<?= $log['id'] ?>, '<?= htmlspecialchars($log['filename'], ENT_QUOTES) ?>')">
                                        <i class="fa-solid fa-trash fs-6"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($logs) && $pagination['total_pages'] > 1): ?>
    <div class="mt-4">
        <?= \App\Core\Pagination::render($pagination, BASE_URL . '/excel-logs') ?>
    </div>
<?php endif; ?>


<div class="modal fade" id="modalDeleteLog" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    Xác nhận xóa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fa-solid fa-exclamation-triangle text-danger" style="font-size: 4rem;"></i>
                </div>

                <p class="text-center fs-5 mb-0">
                    Bạn có thật sự muốn xóa log <strong class="text-danger" id="delete_filename"></strong> hay không?
                </p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">
                    </i> Xóa
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function openDeleteModal(id, filename) {
        document.getElementById('delete_filename').textContent = filename;
        document.getElementById('confirmDeleteBtn').href = '<?= BASE_URL ?>/excel-logs/delete?id=' + id;

        const modal = new bootstrap.Modal(document.getElementById('modalDeleteLog'));
        modal.show();
    }

    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

<?php
$content = ob_get_clean();
require '../app/views/layouts/admin.php';
?>