<?php
// app/core/Auth.php

namespace App\Core;

use App\Core\Database;
use App\Models\User;

class Auth
{
    public static function attempt($email, $password)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'] ?: $user['username'];
            $_SESSION['role']      = $user['role'];
            return true;
        }
        return false;
    }

    public static function check()
    {
        return isset($_SESSION['user_id']);
    }

    public static function user()
    {
        if (self::check()) {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            return $stmt->fetch();
        }
        return null;
    }

    public static function requireLogin()
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập!';
            redirect(BASE_URL . '/login');
        }
    }

    public static function requireRole($allowedRoles = [])
    {
        if (!self::check()) {
            redirect('/login');
        }

        $currentRole = $_SESSION['role'] ?? '';

        if (!empty($allowedRoles) && !in_array($currentRole, $allowedRoles)) {
            die('<h1 style="color:red; text-align:center; margin-top:100px">
                    Bạn không có quyền truy cập trang này!<br>
                    <a href="/quan-ly-thiet-bi/public/dashboard">Quay lại trang chủ</a>
                 </h1>');
        }
    }

    public static function validateSession()
    {
        if (!self::check()) return;

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT is_active FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();

        if (!$user || !$user['is_active']) {
            $_SESSION['error'] = 'Tài khoản của bạn đã bị KHÓA bởi quản trị viên!';
            self::logout();
        }
    }

    public static function hasRole($role)
    {
        return ($_SESSION['role'] ?? '') === $role;
    }

    // public static function user()
    // {
    //     if (isset($_SESSION['user_id'])) {
    //         return \App\Models\User::find($_SESSION['user_id']);
    //     }
    //     return null;
    // }

    public static function logout()
    {
        unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['role']);
        session_destroy();
        redirect('/login');
    }
}
