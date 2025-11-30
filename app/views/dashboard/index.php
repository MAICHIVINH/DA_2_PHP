<?php
// app/views/dashboard/index.php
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

    .stat-card-new {
        background: white;
        border-radius: 18px;
        padding: 24px;
        height: 100%;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border: none;
    }

    .stat-card-new::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: var(--border-color);
    }

    .stat-icon-big {
        font-size: 4.5rem;
        opacity: 0.1;
        position: absolute;
        right: 15px;
        bottom: 10px;
        pointer-events: none;
    }

    .icon-circle {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        flex-shrink: 0;
    }

    .stat-number {
        font-size: 2.4rem;
        font-weight: 800;
        color: #2c3e50;
        line-height: 1;
    }

    .stat-label {
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.89rem;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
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

    .export-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        padding: 25px;
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .export-btn {
        background: white;
        color: #667eea;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .export-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        background: #f8f9fa;
    }

    .chart-container {
        position: relative;
        background: white;
        padding: 20px;
        border-radius: 12px;
        height: 350px;
    }

    .chart-title {
        font-size: 16px;
        font-weight: 600;
        color: #34495e;
        margin-bottom: 15px;
        text-align: center;
    }
</style>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="dashboard-title">
                Xin chào, <strong><?= htmlspecialchars($user['full_name'] ?? $user['username']) ?></strong>
            </h1>
            <p class="text-muted fs-6">
                Vai trò: <span class="badge bg-primary fs-6"><?= strtoupper($_SESSION['role']) ?></span>
            </p>
        </div>

        <!-- Nút Export Excel cho Admin và Technician -->
        <?php if (in_array($role, ['admin', 'technician'])): ?>
            <div>
                <a href="<?= BASE_URL ?>/dashboard/export" class="btn btn-success">
                    <i class="fas fa-file-excel"></i> Xuất Excel
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- ==================== ADMIN ====================== -->
    <?php if ($role === 'admin'): ?>

        <!-- PHẦN 1: THỐNG KÊ TỔNG QUAN -->
        <div class="section-title"><i class="fas fa-tachometer-alt"></i> Thống kê tổng quan</div>

        <div class="row g-4">
            <!-- Tổng phòng -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#4e73df">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng số phòng</div>
                            <div class="stat-number"><?= $totalRooms ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thiết bị -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#1cc88a">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-success bg-opacity-10 text-success">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng thiết bị</div>
                            <div class="stat-number"><?= $totalDevices ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lượt đặt -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#36b9cc">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-info bg-opacity-10 text-info">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng lượt đặt</div>
                            <div class="stat-number"><?= $totalBookings ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#e74a3b">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-danger bg-opacity-10 text-danger">
                            <i class="fas fa-bug"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng báo lỗi</div>
                            <div class="stat-number"><?= $totalIncidents ?></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- BIỂU ĐỒ ADMIN -->
        <div class="section-title mt-4">
            <i class="fas fa-chart-pie"></i> Biểu đồ phân tích
        </div>

        <div class="row g-3">
            <div class="col-xl-6">
                <div class="chart-container">
                    <div class="chart-title">Trạng thái đặt phòng</div>
                    <canvas id="bookingStatusChart"></canvas>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="chart-container">
                    <div class="chart-title">Trạng thái báo lỗi thiết bị</div>
                    <canvas id="incidentStatusChart"></canvas>
                </div>
            </div>
        </div>
    <?php endif; ?>


    <!-- ===================== LECTURER ====================== -->
    <?php if ($role === 'lecturer'): ?>
        <div class="section-title"><i class="fas fa-chart-pie"></i> Tổng quan của giảng viên</div>

        <div class="row g-4">
            <!-- Tổng phòng -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#4e73df">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng số phòng</div>
                            <div class="stat-number"><?= $totalRooms ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thiết bị -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#1cc88a">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-success bg-opacity-10 text-success">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng thiết bị</div>
                            <div class="stat-number"><?= $totalDevices ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lượt đặt -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#36b9cc">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-info bg-opacity-10 text-info">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng lượt đặt</div>
                            <div class="stat-number"><?= $totalBookings ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#e74a3b">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-danger bg-opacity-10 text-danger">
                            <i class="fas fa-bug"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng báo lỗi</div>
                            <div class="stat-number"><?= $totalIncidents ?></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- BIỂU ĐỒ LECTURER -->
        <div class="section-title mt-4">
            <i class="fas fa-chart-pie"></i> Biểu đồ thống kê
        </div>
        <div class="row g-3">
            <div class="col-xl-8 mx-auto">
                <div class="chart-container" style="height: 300px;">
                    <div class="chart-title">Trạng thái đặt phòng</div>
                    <canvas id="lecturerBookingChart"></canvas>
                </div>
            </div>
        </div>
    <?php endif; ?>


    <!-- ===================== STUDENT ====================== -->
    <?php if ($role === 'student'): ?>
        <div class="section-title"><i class="fas fa-user"></i> Lượt đặt của bạn</div>

        <div class="row g-4">
            <!-- Tổng phòng -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#4e73df">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng số phòng</div>
                            <div class="stat-number"><?= $totalRooms ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thiết bị -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#1cc88a">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-success bg-opacity-10 text-success">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng thiết bị</div>
                            <div class="stat-number"><?= $totalDevices ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lượt đặt -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#36b9cc">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-info bg-opacity-10 text-info">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng lượt đặt</div>
                            <div class="stat-number"><?= $totalBookings ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#e74a3b">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-danger bg-opacity-10 text-danger">
                            <i class="fas fa-bug"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng báo lỗi</div>
                            <div class="stat-number"><?= $totalIncidents ?></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- BIỂU ĐỒ STUDENT -->
        <div class="section-title mt-4">
            <i class="fas fa-chart-pie"></i> Thống kê của tôi
        </div>
        <div class="row g-3">
            <div class="col-xl-8 mx-auto">
                <div class="chart-container" style="height: 300px;">
                    <div class="chart-title">Trạng thái đặt phòng của tôi</div>
                    <canvas id="studentBookingChart"></canvas>
                </div>
            </div>
        </div>
    <?php endif; ?>


    <!-- ===================== TECHNICIAN ====================== -->
    <?php if ($role === 'technician'): ?>
        <div class="section-title"><i class="fas fa-tools"></i> Công việc kỹ thuật viên</div>

        <div class="row g-4">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#1cc88a">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-success bg-opacity-10 text-success">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng thiết bị</div>
                            <div class="stat-number"><?= $totalDevices ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#e74a3b">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-danger bg-opacity-10 text-danger">
                            <i class="fas fa-bug"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Tổng báo lỗi</div>
                            <div class="stat-number"><?= $totalIncidents ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#f6c23e">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Chờ xử lý</div>
                            <div class="stat-number"><?= $newIncidents ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card-new" style="--border-color:#4e73df">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-tools"></i>
                        </div>
                        <div class="ms-4">
                            <div class="stat-label">Đang xử lý</div>
                            <div class="stat-number"><?= $inProgressIncidents ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BIỂU ĐỒ TECHNICIAN -->
        <div class="section-title mt-4">
            <i class="fas fa-chart-bar"></i> Biểu đồ phân tích
        </div>
        <div class="row g-3">
            <div class="col-xl-6">
                <div class="chart-container">
                    <div class="chart-title">Trạng thái báo lỗi</div>
                    <canvas id="techIncidentChart"></canvas>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="chart-container">
                    <div class="chart-title">Công việc của tôi</div>
                    <canvas id="techWorkChart"></canvas>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // Cấu hình chung cho biểu đồ
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.font.size = 13;

    <?php if ($role === 'admin'): ?>
        // Biểu đồ trạng thái đặt phòng (Admin)
        const bookingCtx = document.getElementById('bookingStatusChart');
        if (bookingCtx) {
            new Chart(bookingCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Chờ duyệt', 'Đã duyệt', 'Từ chối'],
                    datasets: [{
                        data: [<?= $pendingBookings ?>, <?= $approvedBookings ?>, <?= $rejectedBookings ?>],
                        backgroundColor: ['#ffc107', '#28a745', '#dc3545'],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });
        }

        // Biểu đồ trạng thái báo lỗi (Admin)
        const incidentCtx = document.getElementById('incidentStatusChart');
        if (incidentCtx) {
            new Chart(incidentCtx, {
                type: 'bar',
                data: {
                    labels: ['Chờ xử lý', 'Đang xử lý', 'Đã xử lý'],
                    datasets: [{
                        label: 'Số lượng',
                        data: [<?= $newIncidents ?>, <?= $inProgressIncidents ?>, <?= $resolvedIncidents ?>],
                        backgroundColor: ['#ffc107', '#007bff', '#28a745'],
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }
    <?php endif; ?>

    <?php if ($role === 'lecturer'): ?>
        // Biểu đồ cho Lecturer (giống Student vì có quyền giống nhau)
        const lecturerCtx = document.getElementById('lecturerBookingChart');
        if (lecturerCtx) {
            const lecturerRejected = <?= $rejectedBookings ?>;
            new Chart(lecturerCtx, {
                type: 'polarArea',
                data: {
                    labels: ['Chờ duyệt', 'Đã duyệt', 'Bị từ chối'],
                    datasets: [{
                        data: [<?= $pendingBookings ?>, <?= $approvedBookings ?>, lecturerRejected],
                        backgroundColor: [
                            'rgba(255, 193, 7, 0.7)',
                            'rgba(40, 167, 69, 0.7)',
                            'rgba(220, 53, 69, 0.7)'
                        ],
                        borderColor: [
                            '#ffc107',
                            '#28a745',
                            '#dc3545'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                usePointStyle: true,
                                font: {
                                    size: 13
                                }
                            }
                        }
                    },
                    scales: {
                        r: {
                            ticks: {
                                stepSize: 1,
                                backdropColor: 'transparent'
                            }
                        }
                    }
                }
            });
        }
    <?php endif; ?>

    <?php if ($role === 'student'): ?>
        // Biểu đồ cho Student - Hiển thị tất cả trạng thái bao gồm cả rejected
        const studentCtx = document.getElementById('studentBookingChart');
        if (studentCtx) {
            const myRejected = <?= $myBookings - $myPending - $myApproved ?>;
            new Chart(studentCtx, {
                type: 'polarArea',
                data: {
                    labels: ['Chờ duyệt', 'Đã duyệt', 'Bị từ chối'],
                    datasets: [{
                        data: [<?= $myPending ?>, <?= $myApproved ?>, myRejected],
                        backgroundColor: [
                            'rgba(255, 193, 7, 0.7)',
                            'rgba(40, 167, 69, 0.7)',
                            'rgba(220, 53, 69, 0.7)'
                        ],
                        borderColor: [
                            '#ffc107',
                            '#28a745',
                            '#dc3545'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                usePointStyle: true,
                                font: {
                                    size: 13
                                }
                            }
                        }
                    },
                    scales: {
                        r: {
                            ticks: {
                                stepSize: 1,
                                backdropColor: 'transparent'
                            }
                        }
                    }
                }
            });
        }
    <?php endif; ?>

    <?php if ($role === 'technician'): ?>
        // Biểu đồ trạng thái báo lỗi (Technician)
        const techIncidentCtx = document.getElementById('techIncidentChart');
        if (techIncidentCtx) {
            new Chart(techIncidentCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Chờ xử lý', 'Đang xử lý', 'Đã xử lý'],
                    datasets: [{
                        data: [<?= $newIncidents ?>, <?= $inProgressIncidents ?>, <?= $resolvedIncidents ?>],
                        backgroundColor: ['#ffc107', '#007bff', '#28a745'],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });
        }

        // Biểu đồ công việc của technician
        const techWorkCtx = document.getElementById('techWorkChart');
        if (techWorkCtx) {
            new Chart(techWorkCtx, {
                type: 'bar',
                data: {
                    labels: ['Tôi nhận', 'Tôi đã xử lý'],
                    datasets: [{
                        label: 'Số lượng',
                        data: [<?= $myAssignedIncidents ?>, <?= $myResolvedIncidents ?>],
                        backgroundColor: ['#6f42c1', '#343a40'],
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }
    <?php endif; ?>
</script>

<?php
$content = ob_get_clean();
require '../app/views/layouts/admin.php';
?>