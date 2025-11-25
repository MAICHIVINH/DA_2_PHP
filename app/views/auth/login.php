<?php
// app/views/auth/login.php
$title = "Đăng nhập";
ob_start(); ?>

<div class="card">
    <h2>QUẢN LÝ PHÒNG LAB</h2>
    <p>Đăng nhập hệ thống</p>

    <!-- ACTION PHẢI LÀ ĐƯỜNG DẪN ĐẦY ĐỦ -->
    <form method="POST" action="<?= BASE_URL ?>/login">
        <input type="email" name="email" placeholder="Email" required value="admin@lab.com">
        <input type="password" name="password" placeholder="Mật khẩu" required value="password">
        <button type="submit">Đăng Nhập</button>
    </form>

    <p><small>Tài khoản: <strong>admin@lab.com</strong> / <strong>password</strong></small></p>
</div>

<?php
$content = ob_get_clean();
require '../app/views/layouts/main.php';
?>