<?php
// app/controllers/AuthController.php
namespace App\Controllers;

use App\Core\Auth;

class AuthController
{
    public function login()
    {
        if (Auth::check()) redirect('/dashboard');
        view('auth/login');
    }

    public function processLogin()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ thông tin!';
            redirect('/login');
        }

        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // Nếu tài khoản bị khóa
            if (!$user['is_active']) {
                $_SESSION['error'] = 'Tài khoản của bạn đã bị khóa!';
                redirect('/login');
            }

            // Kiểm tra mật khẩu
            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['full_name'] ?: $user['username'];
                $_SESSION['role']      = $user['role'];
                $_SESSION['success'] = 'Đăng nhập thành công!';
                redirect('/dashboard');
            }
        }

        $_SESSION['error'] = 'Email hoặc mật khẩu không đúng!';
        redirect('/login');
    }

    public function logout()
    {
        Auth::logout();
        redirect('/login');
    }
}
