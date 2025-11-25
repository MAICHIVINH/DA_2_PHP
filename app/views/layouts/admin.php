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
        /* ===== BODY & BASE ===== */
        body {
            background: #f4f7fd;
            /* nền sáng dịu mắt */
            font-family: 'Inter', sans-serif;
            overflow: hidden;
            /* không scroll cả page */
            color: #1f2937;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #f1f1f1ff;
            /* màu tối hiện đại */
            color: #f1f5f9;
            padding-top: 25px;
            overflow: hidden;
            box-shadow: 4px 0 16px rgba(0, 0, 0, 0.15);
        }

        .sidebar h4 {
            font-size: 24px;
            font-weight: 700;
            color: #7024c6ff;
            text-align: center;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        .sidebar a {
            color: #000000ff;
            padding: 14px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            border-radius: 0 12px 12px 0;
        }

        .sidebar a i {
            font-size: 18px;
            color: #000000ff;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #6b96d3ff;
            color: #fff;
            border-left: 4px solid #38bdf8;
            /* gradient xanh sáng */
        }

        .sidebar .active {
            background: #3b82f6;
            color: #fff !important;
            border-left: 4px solid #fff;
        }

        hr {
            border-color: rgba(255, 255, 255, 0.2);
            margin: 20px 0;
        }

        /* ===== CONTENT ===== */
        .content-wrapper {
            margin-left: 260px;
            height: 100vh;
            overflow-y: auto;
            /* chỉ content scroll */
            padding: 30px;
            background: #f4f7fd;
        }

        .content-box {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            /* transition: transform 0.2s ease, box-shadow 0.2s ease; */
        }

        /* .content-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
    } */

        /* ===== CARDS ===== */
        .card {
            border: none;
            border-radius: 14px;
            /* transition: transform 0.2s ease, box-shadow 0.2s ease; */
        }

        /* .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 20px rgba(0,0,0,0.15);
    } */

        .card .card-body {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Dashboard card colors */
        .card-primary {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            color: #fff;
        }

        .card-success {
            background: linear-gradient(135deg, #22c55e, #4ade80);
            color: #fff;
        }

        .card-warning {
            background: linear-gradient(135deg, #f59e0b, #fcd34d);
            color: #fff;
        }

        .card-danger {
            background: linear-gradient(135deg, #ef4444, #f87171);
            color: #fff;
        }

        .card-info {
            background: linear-gradient(135deg, #0ea5e9, #38bdf8);
            color: #fff;
        }

        .card i {
            font-size: 36px;
            opacity: 0.85;
        }

        /* Quick action buttons */
        .quick-action-btn {
            border-radius: 12px;
            padding: 14px 22px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .quick-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        }

        /* TOAST */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
    </style>



</head>

<body>

    <div class="sidebar">
        <h4 class="text-center mb-4">PHÒNG LAB</h4>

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
        <?php endif; ?>

        <?php if (in_array($_SESSION['role'], ['admin', 'technician'])): ?>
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