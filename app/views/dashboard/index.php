<?php
ob_start();
?>

<style>
    .dashboard-title {
        font-size: 28px;
        font-weight: 700;
        color: #2c3e50;
    }

    .section-title {
        font-size: 20px;
        font-weight: 600;
        margin: 25px 0 15px;
        color: #34495e;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .stat-card {
        border-radius: 12px;
        padding: 22px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.12);
    }

    .stat-icon {
        opacity: 0.25;
    }

    .quick-card {
        padding: 25px;
        border-radius: 15px;
        background: #f8fafc;
        border: 1px solid #e3e7ea;
        transition: 0.15s;
    }

    .quick-card:hover {
        background: #eef3f7;
    }
</style>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h1 class="dashboard-title">
            👋 Xin chào, <strong><?= htmlspecialchars($user['full_name'] ?? $user['username']) ?></strong>
        </h1>
        <p class="text-muted fs-6">
            Vai trò: <span class="badge bg-primary fs-6"><?= strtoupper($_SESSION['role']) ?></span>
        </p>
    </div>

    <!-- ==================== ADMIN ====================== -->
    <?php if ($role === 'admin'): ?>

        <!-- PHẦN 1: THỐNG KÊ TỔNG QUAN -->
        <div class="section-title">
            <i class="fas fa-chart-bar"></i> Thống kê tổng quan
        </div>

        <div class="row g-3">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-primary border-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-primary fw-bold text-uppercase small mb-1">Tổng số phòng</p>
                            <h3 class="fw-bold"><?= $totalRooms ?></h3>
                        </div>
                        <i class="fas fa-door-open fa-3x stat-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-success border-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-success fw-bold text-uppercase small mb-1">Tổng thiết bị</p>
                            <h3 class="fw-bold"><?= $totalDevices ?></h3>
                        </div>
                        <i class="fas fa-microchip fa-3x stat-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-info border-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-info fw-bold text-uppercase small mb-1">Tổng lượt đặt</p>
                            <h3 class="fw-bold"><?= $totalBookings ?></h3>
                        </div>
                        <i class="fas fa-calendar-check fa-3x stat-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-warning border-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-warning fw-bold text-uppercase small mb-1">Chờ duyệt</p>
                            <h3 class="fw-bold"><?= $pendingBookings ?></h3>
                        </div>
                        <i class="fas fa-clock fa-3x stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- PHẦN 2: THIẾT BỊ -->
        <div class="section-title">
            <i class="fas fa-bug"></i> Thống kê báo lỗi thiết bị
        </div>

        <div class="row g-3">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-info border-4">
                    <p class="text-info fw-bold text-uppercase small mb-1">Tổng báo lỗi</p>
                    <h3 class="fw-bold"><?= $totalIncidents ?></h3>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-warning border-4">
                    <p class="text-warning fw-bold text-uppercase small mb-1">Chờ xử lý</p>
                    <h3 class="fw-bold"><?= $newIncidents ?></h3>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-primary border-4">
                    <p class="text-primary fw-bold text-uppercase small mb-1">Đang xử lý</p>
                    <h3 class="fw-bold"><?= $inProgressIncidents ?></h3>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-success border-4">
                    <p class="text-success fw-bold text-uppercase small mb-1">Đã xử lý xong</p>
                    <h3 class="fw-bold"><?= $resolvedIncidents ?></h3>
                </div>
            </div>
        </div>
    <?php endif; ?>


    <!-- ===================== LECTURER ====================== -->
    <?php if ($role === 'lecturer'): ?>
        <div class="section-title"><i class="fas fa-chart-pie"></i> Tổng quan của giảng viên</div>

        <div class="row g-3">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-primary border-4">
                    <p class="text-primary small fw-bold">Tổng phòng</p>
                    <h3 class="fw-bold"><?= $totalRooms ?></h3>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-success border-4">
                    <p class="text-success small fw-bold">Tổng thiết bị</p>
                    <h3 class="fw-bold"><?= $totalDevices ?></h3>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-info border-4">
                    <p class="text-info small fw-bold">Tổng lượt đặt</p>
                    <h3 class="fw-bold"><?= $totalBookings ?></h3>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-warning border-4">
                    <p class="text-warning small fw-bold">Chờ duyệt</p>
                    <h3 class="fw-bold"><?= $pendingBookings ?></h3>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-2">
            <div class="col-xl-4 col-md-6">
                <div class="stat-card border-start border-success border-4">
                    <p class="text-success small fw-bold">Đã duyệt</p>
                    <h3 class="fw-bold"><?= $approvedBookings ?></h3>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="stat-card border-start border-danger border-4">
                    <p class="text-danger small fw-bold">Từ chối</p>
                    <h3 class="fw-bold"><?= $rejectedBookings ?></h3>
                </div>
            </div>
        </div>
    <?php endif; ?>


    <!-- ===================== STUDENT ====================== -->
    <?php if ($role === 'student'): ?>
        <div class="section-title"><i class="fas fa-user"></i> Lượt đặt của bạn</div>

        <div class="row g-3">
            <div class="col-xl-4 col-md-6">
                <div class="stat-card border-start border-info border-4">
                    <p class="text-info small fw-bold">Tổng lượt đặt</p>
                    <h3 class="fw-bold"><?= $myBookings ?></h3>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="stat-card border-start border-warning border-4">
                    <p class="text-warning small fw-bold">Chờ duyệt</p>
                    <h3 class="fw-bold"><?= $myPending ?></h3>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="stat-card border-start border-success border-4">
                    <p class="text-success small fw-bold">Đã duyệt</p>
                    <h3 class="fw-bold"><?= $myApproved ?></h3>
                </div>
            </div>
        </div>
    <?php endif; ?>


    <!-- ===================== TECHNICIAN ====================== -->
    <?php if ($role === 'technician'): ?>
        <div class="section-title"><i class="fas fa-tools"></i> Công việc kỹ thuật viên</div>

        <div class="row g-3">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-success border-4">
                    <p class="text-success small fw-bold">Tổng thiết bị</p>
                    <h3 class="fw-bold"><?= $totalDevices ?></h3>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-info border-4">
                    <p class="text-info small fw-bold">Tổng báo lỗi</p>
                    <h3 class="fw-bold"><?= $totalIncidents ?></h3>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-warning border-4">
                    <p class="text-warning small fw-bold">Chờ xử lý</p>
                    <h3 class="fw-bold"><?= $newIncidents ?></h3>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card border-start border-primary border-4">
                    <p class="text-primary small fw-bold">Đang xử lý</p>
                    <h3 class="fw-bold"><?= $inProgressIncidents ?></h3>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-2">
            <div class="col-xl-4 col-md-6">
                <div class="stat-card border-start border-success border-4">
                    <p class="text-success small fw-bold">Đã xử lý</p>
                    <h3 class="fw-bold"><?= $resolvedIncidents ?></h3>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="stat-card border-start border-purple border-4">
                    <p class="text-purple small fw-bold">Tôi nhận xử lý</p>
                    <h3 class="fw-bold"><?= $myAssignedIncidents ?></h3>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="stat-card border-start border-dark border-4">
                    <p class="text-dark small fw-bold">Tôi đã xử lý</p>
                    <h3 class="fw-bold"><?= $myResolvedIncidents ?></h3>
                </div>
            </div>
        </div>
    <?php endif; ?>


    <!-- ===================== HÀNH ĐỘNG NHANH ====================== -->
    <div class="section-title mt-4">
        <i class="fas fa-bolt"></i> Hành động nhanh
    </div>

    <div class="quick-card">
        <div class="d-flex flex-wrap gap-3">
            <a href="<?= BASE_URL ?>/bookings/create" class="btn btn-success btn-lg">
                <i class="fas fa-plus"></i> Đặt phòng mới
            </a>
            <a href="<?= BASE_URL ?>/bookings" class="btn btn-primary btn-lg">
                <i class="fas fa-list"></i> Xem lịch đặt
            </a>
            <a href="<?= BASE_URL ?>/bookings/calendar" class="btn btn-info btn-lg text-white">
                <i class="fas fa-calendar"></i> Lịch tổng quan
            </a>
        </div>
    </div>

</div>

<?php
$content = ob_get_clean();
require '../app/views/layouts/admin.php';
?>