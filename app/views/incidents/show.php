<?php ob_start(); ?>

<div class="container-fluid py-4 px-3 px-md-5">
    <!-- HEADER + TRẠNG THÁI -->
    <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="d-flex align-items-center">
            <a href="<?= BASE_URL ?>/incidents" class="btn btn-outline-secondary rounded-pill me-4 shadow-sm">
                <i class="bi bi-arrow-left fs-5"></i>
            </a>
            <div>
                <h2 class="fw-bold mb-1 text-primary">
                    Báo lỗi #<?= sprintf('%04d', $incident['id']) ?>
                </h2>
                <p class="text-muted small mb-0">
                    Báo lúc <?= date('H:i, d/m/Y', strtotime($incident['created_at'])) ?>
                    <?php if ($incident['resolved_at']): ?>
                        • Đã xử lý lúc <?= date('H:i, d/m/Y', strtotime($incident['resolved_at'])) ?>
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <!-- TRẠNG THÁI LỚN -->
        <?php
        $status = match ($incident['status']) {
            'new' => ['label' => 'MỚI', 'bg' => 'danger'],
            'in_progress' => ['label' => 'ĐANG XỬ LÝ', 'bg' => 'warning'],
            'resolved' => ['label' => 'ĐÃ XỬ LÝ', 'bg' => 'success'],
            default => ['label' => 'KHÔNG XÁC ĐỊNH', 'bg' => 'secondary']
        };
        ?>
        <div class="d-inline-flex align-items-center bg-<?= $status['bg'] ?> text-white px-4 py-2 rounded-pill shadow-lg">
            <span class="fw-bold"><?= $status['label'] ?></span>
        </div>
    </div>

    <!-- TOÀN BỘ THÔNG TIN TRONG 1 CARD DUY NHẤT -->
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header bg-gradient-primary text-white py-4">
            <h4 class="mb-0 fw-bold">
                Chi tiết phiếu báo lỗi
            </h4>
        </div>

        <div class="card-body p-0">
            <!-- SECTION 1: NỘI DUNG LỖI -->
            <div class="bg-light-subtle p-4 border-bottom">
                <div class="row align-items-start">
                    <div class="col-lg-8">
                        <h4 class="fw-bold text-danger mb-3"><?= htmlspecialchars($incident['title']) ?></h4>
                        <div class="mb-4">
                            <span class="badge bg-<?= $incident['severity'] == 'high' ? 'danger' : ($incident['severity'] == 'medium' ? 'warning' : 'info') ?> px-4 py-2 fs-4">
                                <i class="bi bi-exclamation-diamond-fill me-1 fs-2"></i>
                                <?= $incident['severity'] == 'high' ? 'KHẨN CẤP' : ($incident['severity'] == 'medium' ? 'TRUNG BÌNH' : 'THẤP') ?>
                            </span>
                        </div>

                        <div class="bg-white rounded-4 p-4 border shadow-sm">
                            <p class="fw-medium text-dark mb-2">Mô tả chi tiết:</p>
                            <div style="white-space: pre-wrap; min-height: 80px;">
                                <?= nl2br(htmlspecialchars($incident['description'] ?? '<em class="text-muted">Không có mô tả</em>')) ?>
                            </div>
                        </div>
                    </div>

                    <!-- NGƯỜI BÁO + KỸ THUẬT VIÊN (bên phải trên mobile sẽ xuống dưới) -->
                    <div class="col-lg-4 mt-4 mt-lg-0">
                        <div class="text-center text-lg-start">
                            <small class="text-muted d-block mb-3"><i class="bi bi-person-badge-fill"></i> Người báo lỗi</small>
                            <div class="d-flex align-items-center justify-content-center justify-content-lg-start gap-3">
                                <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:60px;height:60px;font-size:26px;">
                                    <?= strtoupper(substr($incident['reporter_name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="fw-bold"><?= htmlspecialchars($incident['reporter_name']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($incident['reporter_email']) ?></small>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 d-lg-none">

                        <div class="text-center text-lg-start mt-4">
                            <small class="text-muted d-block mb-3"><i class="bi bi-tools"></i> Kỹ thuật viên</small>
                            <?php if ($incident['technician_name']): ?>
                                <div class="d-flex align-items-center justify-content-center justify-content-lg-start gap-3">
                                    <div class="avatar bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:60px;height:60px;font-size:26px;">
                                        <?= strtoupper(substr($incident['technician_name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold"><?= htmlspecialchars($incident['technician_name']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($incident['technician_email']) ?></small>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p class="text-muted mb-0"><em>Chưa phân công</em></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: THÔNG TIN THIẾT BỊ -->
            <div class="p-4 border-bottom bg-white">
                <h5 class="fw-bold text-info mb-4"> Thiết bị gặp lỗi</h5>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-tag-fill text-primary fs-3 me-3"></i>
                            <div>
                                <small class="text-muted">Mã tài sản</small>
                                <p class="fw-bold fs-5 mb-0 text-primary"><?= htmlspecialchars($incident['asset_tag']) ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-cpu-fill text-info fs-3 me-3"></i>
                            <div>
                                <small class="text-muted">Model</small>
                                <p class="fw-semibold mb-0"><?= htmlspecialchars($incident['model'] ?? '—') ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-building-fill text-success fs-3 me-3"></i>
                            <div>
                                <small class="text-muted">Phòng</small>
                                <p class="fw-semibold mb-0"><?= htmlspecialchars($incident['room_name'] ?? '<em class="text-muted">Chưa gắn</em>') ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-geo-alt-fill text-warning fs-3 me-3"></i>
                            <div>
                                <small class="text-muted">Vị trí</small>
                                <p class="fw-semibold mb-0"><?= htmlspecialchars($incident['assigned_slot'] ?? '—') ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: HÀNH ĐỘNG NHANH (nằm dưới cùng) -->
            <div class="bg-light-subtle p-4 text-center text-lg-start">
                <h5 class="fw-bold mb-4"></i> Hành động nhanh</h5>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    <?php if ($incident['status'] == 'new' && in_array($_SESSION['role'], ['admin', 'technician'])): ?>
                        <a href="<?= BASE_URL ?>/incidents/assign?id=<?= $incident['id'] ?>"
                            class="btn btn-lg btn-primary rounded-pill px-5 shadow">
                             Nhận xử lý ngay
                        </a>
                    <?php endif; ?>

                    <?php if ($incident['status'] == 'in_progress' && in_array($_SESSION['role'], ['admin', 'technician'])): ?>
                        <a href="<?= BASE_URL ?>/incidents/resolve?id=<?= $incident['id'] ?>"
                            class="btn btn-lg btn-success rounded-pill px-5 shadow">
                             Đánh dấu đã sửa xong
                        </a>
                    <?php endif; ?>

                    <?php if ($incident['status'] == 'resolved'): ?>
                        <div class="text-success fw-bold fs-4">
                            <i class="bi bi-patch-check-fill me-2"></i>
                            Phiếu đã được xử lý thành công!
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS RIÊNG – CHỈ 1 CARD DUY NHẤT -->
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #2563eb, #3b82f6) !important;
    }

    .bg-light-subtle {
        background-color: #f8fafc !important;
    }

    .avatar {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    }
</style>

<?php
$content = ob_get_clean();
require '../app/views/layouts/admin.php';
?>