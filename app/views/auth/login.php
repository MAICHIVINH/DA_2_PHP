<?php
// app/views/auth/login.php
$title = "Đăng nhập hệ thống";
ob_start();
?>

<style>
    .login-wrapper {
        min-height: 100vh;
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        width: 100%;
        max-width: 420px;
        overflow: hidden;
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-header {
        background: linear-gradient(135deg, #2c7be5, #1e56a0);
        color: white;
        text-align: center;
        padding: 30px 20px;
    }

    .login-header i {
        font-size: 48px;
        margin-bottom: 12px;
        opacity: 0.9;
    }

    .login-header h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
    }

    .login-header p {
        margin: 8px 0 0;
        opacity: 0.9;
        font-size: 14px;
    }

    .login-body {
        padding: 40px 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #2d3748;
        font-weight: 500;
        font-size: 14px;
    }

    .form-control {
        width: 91%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: #2c7be5;
        box-shadow: 0 0 0 3px rgba(44, 123, 229, 0.15);
    }

    .btn-login {
        width: 100%;
        padding: 13px;
        background: #2c7be5;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-login:hover {
        background: #1e56a0;
        transform: translateY(-2px);
    }

    .login-footer {
        text-align: center;
        padding: 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        font-size: 13px;
        color: #64748b;
    }

    .school-name {
        margin-top: 8px;
        font-weight: 600;
        color: #1e40af;
    }
</style>

<div class="login-wrapper fixed">
    <div class="login-card">
        <div class="login-header">
            <div style="font-size:48px;">🖥️</div>
            <h1>HỆ THỐNG QUẢN LÝ PHÒNG MÁY</h1>
            <p>Quản lý phòng lab & thiết bị công nghệ thông tin</p>
        </div>

        <div class="login-body">

            <form method="POST" action="<?= BASE_URL ?>/login">
                <div class="form-group">
                    <label for="email">Email đăng nhập</label>
                    <input type="email" id="email" name="email" class="form-control"
                        placeholder="Nhập email của bạn" required
                        value="<?= htmlspecialchars($old_email ?? 'admin@lab.com') ?>">
                </div>

                <div class="form-group">
                    <label for="password">Mật khẩu</label>
                    <input type="password" id="password" name="password" class="form-control"
                        placeholder="Nhập mật khẩu" required>
                </div>

                <button type="submit" class="btn-login">
                    Đăng nhập hệ thống
                </button>
            </form>
        </div>

        <div class="login-footer">
            HỆ THỐNG QUẢN LÝ ĐẶT PHÒNG VÀ THIẾT BỊ CNTT<br>
            <span class="school-name">TRƯỜNG ĐẠI HỌC XYZ</span>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require '../app/views/layouts/main.php';
?>