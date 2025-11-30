<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Phòng Lab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />

    <style>
        :root {
            --primary: #2563eb;
            /* Xanh dương đậm - chủ đạo */
            --primary-light: #60a5fa;
            --primary-dark: #1d4ed8;
            --success: #10b981;
            /* Xanh lá tươi */
            --success-light: #34d399;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #0ea5e9;
            --gray-100: #f8fafc;
            --gray-200: #e2e8f0;
            --gray-700: #334155;
            --gray-900: #0f172a;
            --sidebar-bg: #dcdfe9ff;
            /* Đen xám đậm - sang trọng */
            --sidebar-active: #2563eb;
            --border-radius: 14px;
        }

        /* ===== BODY ===== */
        body {
            background: linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%);
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: var(--gray-900);
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 270px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar-bg);
            color: #cbd5e1;
            padding-top: 30px;
            box-shadow: 6px 0 20px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        .sidebar h4 {
            color: #247ae2ff;
            font-weight: 800;
            font-size: 22px;
            text-align: center;
            margin-bottom: 40px;
            letter-spacing: 1px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .sidebar a {
            color: #080808ff;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            margin: 4px 12px;
            border-radius: 10px;
        }

        .sidebar a:hover {
            background: rgba(37, 99, 235, 0.2);
            color: white;
        }

        .sidebar a.active {
            background: var(--primary);
            color: white !important;
            border-left-color: #93c5fd;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }

        .sidebar a i {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        hr {
            border-color: rgba(255, 255, 255, 0.1);
            margin: 24px 20px;
        }

        /* ===== CONTENT ===== */
        .content-wrapper {
            margin-left: 270px;
            min-height: 100vh;
            padding: 30px;
            background: transparent;
        }

        .content-box {
            background: white;
            padding: 32px;
            border-radius: var(--border-radius);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #e0e7ff;
        }

        /* ===== CARDS DASHBOARD ===== */
        .card {
            border: none;
            border-radius: var(--border-radius);
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .card-primary {
            background: linear-gradient(135deg, #2563eb, #3b82f6);
        }

        .card-success {
            background: linear-gradient(135deg, #10b981, #34d399);
        }

        .card-warning {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
        }

        .card-danger {
            background: linear-gradient(135deg, #ef4444, #f87171);
        }

        .card-info {
            background: linear-gradient(135deg, #0ea5e9, #22d3ee);
        }

        .card i {
            font-size: 42px;
            opacity: 0.9;
        }

        .card .card-body {
            padding: 24px;
        }

        .quick-action-btn {
            border-radius: 12px;
            padding: 14px 24px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .quick-action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.25);
        }

        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }

        .text-danger {
            color: #f91919ff !important;
        }

        .text-danger:hover {
            color: #ffffffff !important;
            background: rgba(167, 34, 34, 0.2) !important;
        }
    </style>


</head>

<body>

    <div class="sidebar">
        <h4 class="text-center mb-4">
            Quản Lý Phòng Lab
        </h4>

        <a href="<?= BASE_URL ?>/dashboard" class="<?= strpos($_SERVER['REQUEST_URI'], '/dashboard') !== false ? 'active' : '' ?>">
            <i class="fa-solid fa-house"></i> Trang chủ
        </a>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="<?= BASE_URL ?>/users" class="<?= strpos($_SERVER['REQUEST_URI'], '/users') !== false ? 'active' : '' ?>">
                <i class="fa-solid fa-users"></i> Quản lý người dùng
            </a>

            <a href="<?= BASE_URL ?>/rooms" class="<?= strpos($_SERVER['REQUEST_URI'], '/rooms') !== false ? 'active' : '' ?>">
                <i class="fa-solid fa-door-open"></i> Quản lý phòng
            </a>

            <a href="<?= BASE_URL ?>/excel-logs" class="<?= strpos($_SERVER['REQUEST_URI'], '/excel-logs') !== false ? 'active' : '' ?>">
                <i class="fa-solid fa-file-excel"></i> Lịch sử Excel
            </a>
        <?php endif; ?>

        <?php if (in_array($_SESSION['role'], ['admin', 'technician'])): ?>
            <a href="<?= BASE_URL ?>/device-types" class="<?= strpos($_SERVER['REQUEST_URI'], '/device-types') !== false ? 'active' : '' ?>">
                <i class="fa-solid fa-list"></i> Quản lý loại thiết bị
            </a>
            <a href="<?= BASE_URL ?>/devices" class="<?= strpos($_SERVER['REQUEST_URI'], '/devices') !== false ? 'active' : '' ?>">
                <i class="fa-solid fa-microchip"></i> Quản lý thiết bị
            </a>
            <a href="<?= BASE_URL ?>/replacements" class="<?= strpos($_SERVER['REQUEST_URI'], '/replacements') !== false ? 'active' : '' ?>">
                <i class="fa-solid fa-repeat"></i> Thay thế thiết bị
            </a>
            <a href="<?= BASE_URL ?>/maintenances" class="<?= strpos($_SERVER['REQUEST_URI'], '/maintenances') !== false ? 'active' : '' ?>">
                <i class="fa-solid fa-screwdriver-wrench"></i> Lịch bảo trì
            </a>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>/incidents" class="<?= strpos($_SERVER['REQUEST_URI'], '/incidents') !== false ? 'active' : '' ?>">
            <i class="fa-solid fa-triangle-exclamation"></i> Báo lỗi thiết bị
        </a>

        <?php if (in_array($_SESSION['role'], ['admin', 'lecturer', 'student'])): ?>
            <a href="<?= BASE_URL ?>/bookings" class="<?= strpos($_SERVER['REQUEST_URI'], '/bookings') !== false ? 'active' : '' ?>">
                <i class="fa-solid fa-calendar-check"></i> Đặt phòng
            </a>
        <?php endif; ?>

        <hr>

        <a href="<?= BASE_URL ?>/logout" class="text-danger">
            <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất (<?= htmlspecialchars($_SESSION['user_name']) ?>)
        </a>
    </div>

    <!-- CONTENT -->
    <div class="content-wrapper">
        <div class="content-box">
            <?= $content ?? '' ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <?php require '../app/views/partials/toast.php'; ?>

</body>

</html>