<?php ob_start(); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Chi tiết báo lỗi #<?= $incident['id'] ?></h2>
        <a href="<?= BASE_URL ?>/incidents" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>

    <div class="row">
        <!-- Thông tin báo lỗi -->
        <div class="col-md-9">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Thông tin lỗi</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Tiêu đề:</strong>
                            <p class="mb-0"><?= htmlspecialchars($incident['title']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Mức độ:</strong>
                            <p class="mb-0">
                                <span class="badge bg-<?= $incident['severity'] == 'high' ? 'danger' : ($incident['severity'] == 'medium' ? 'warning' : 'secondary') ?>">
                                    <?= $incident['severity'] == 'high' ? 'Cao (Khẩn cấp)' : ($incident['severity'] == 'medium' ? 'Trung bình' : 'Thấp') ?>
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Mô tả chi tiết:</strong>
                        <p class="mb-0 bg-light p-3 rounded" style="white-space: pre-wrap;"><?= htmlspecialchars($incident['description'] ?? 'Không có mô tả') ?></p>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <strong>Trạng thái:</strong>
                            <p class="mb-0">
                                <span class="badge bg-<?= $incident['status'] == 'resolved' ? 'success' : ($incident['status'] == 'in_progress' ? 'info' : 'secondary') ?>">
                                    <?php
                                    echo match($incident['status']) {
                                        'new' => 'Mới',
                                        'in_progress' => 'Đang xử lý',
                                        'resolved' => 'Đã xử lý',
                                        default => ucfirst($incident['status'])
                                    };
                                    ?>
                                </span>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <strong>Ngày báo:</strong>
                            <p class="mb-0"><?= date('d/m/Y H:i', strtotime($incident['created_at'])) ?></p>
                        </div>
                        <div class="col-md-4">
                            <?php if ($incident['resolved_at']): ?>
                                <strong>Ngày xử lý:</strong>
                                <p class="mb-0"><?= date('d/m/Y H:i', strtotime($incident['resolved_at'])) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thông tin thiết bị -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-laptop"></i> Thông tin thiết bị</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Mã tài sản:</strong>
                            <p class="mb-0"><?= htmlspecialchars($incident['asset_tag']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Model:</strong>
                            <p class="mb-0"><?= htmlspecialchars($incident['model'] ?? 'Không có') ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Phòng:</strong>
                            <p class="mb-0"><?= htmlspecialchars($incident['room_name'] ?? 'Chưa gắn phòng') ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Vị trí:</strong>
                            <p class="mb-0"><?= htmlspecialchars($incident['assigned_slot'] ?? 'Không xác định') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thông tin người liên quan -->
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-header bg-warning">
                    <h5 class="mb-0"><i class="bi bi-person"></i> Người báo</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Họ tên:</strong><br><?= htmlspecialchars($incident['reporter_name']) ?></p>
                    <p class="mb-0"><strong>Email:</strong><br><small><?= htmlspecialchars($incident['reporter_email']) ?></small></p>
                </div>
            </div>

            <?php if ($incident['technician_name']): ?>
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-tools"></i> Kỹ thuật viên</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Họ tên:</strong><br><?= htmlspecialchars($incident['technician_name']) ?></p>
                    <p class="mb-0"><strong>Email:</strong><br><small><?= htmlspecialchars($incident['technician_email']) ?></small></p>
                </div>
            </div>
            <?php else: ?>
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-tools"></i> Kỹ thuật viên</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted text-center mb-0">Chưa có kỹ thuật viên xử lý</p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Hành động -->
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-lightning"></i> Hành động</h5>
                </div>
                <div class="card-body d-grid gap-2">
                    <?php if ($incident['status'] == 'new' && in_array($_SESSION['role'], ['admin', 'technician'])): ?>
                        <a href="<?= BASE_URL ?>/incidents/assign?id=<?= $incident['id'] ?>" class="btn btn-primary">
                            </i> Nhận xử lý
                        </a>
                    <?php endif; ?>
                    
                    <?php if ($incident['status'] == 'in_progress' && in_array($_SESSION['role'], ['admin', 'technician'])): ?>
                        <a href="<?= BASE_URL ?>/incidents/resolve?id=<?= $incident['id'] ?>" class="btn btn-success">
                            </i> Đánh dấu đã sửa xong
                        </a>
                    <?php endif; ?>
                
                </div>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean();
require '../app/views/layouts/admin.php'; ?>