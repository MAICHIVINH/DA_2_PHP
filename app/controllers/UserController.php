<?php
// app/controllers/UserController.php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\User;


class UserController
{
    public function index()
    {
        Auth::requireRole(['admin']);

        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 9;

        $total = User::count($search);
        $pagination = \App\Core\Pagination::create($total, $perPage, $page);
        $users = User::paginate($search, $page, $perPage);

        view('users/index', [
            'users' => $users,
            'pagination' => $pagination,
            'search' => $search
        ]);
    }

    public function create()
    {
        Auth::requireRole(['admin']);
        view('users/create');
    }

    public function store()
    {
        Auth::requireRole(['admin']);
        $full_name = trim($_POST['full_name'] ?? '');
        $username  = trim($_POST['username'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $password  = $_POST['password'] ?? '';
        $role      = $_POST['role'] ?? 'student';

        // Kiểm tra dữ liệu
        if (!$full_name || !$username || !$email || !$password || !$role) {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ thông tin!';
            redirect('/users/create');
        }

        // Mã hóa mật khẩu
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Lưu vào database
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO users (full_name, username, email, password_hash, role, is_active, created_at) VALUES (?, ?, ?, ?, ?, 1, NOW())");
        try {
            $stmt->execute([$full_name, $username, $email, $password_hash, $role]);
            $_SESSION['success'] = 'Tạo người dùng thành công!';
            redirect('/users');
        } catch (\PDOException $e) {
            $_SESSION['error'] = 'Lỗi khi lưu người dùng: ' . $e->getMessage();
            redirect('/users/create');
        }
    }

    public function edit()
    {
        Auth::requireRole(['admin']);
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID người dùng!';
            redirect('/users');
        }
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        if (!$user) {
            $_SESSION['error'] = 'Không tìm thấy người dùng!';
            redirect('/users');
        }
        view('users/edit', ['user' => $user]);
    }

    public function update()
    {
        Auth::requireRole(['admin']);
        $id = $_POST['id'] ?? null;
        $full_name = trim($_POST['full_name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? 'student';
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        if (!$id || !$full_name || !$username || !$email || !$role) {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ thông tin!';
            redirect('/users/edit?id=' . $id);
        }

        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE users SET full_name = ?, username = ?, email = ?, role = ?, is_active = ? WHERE id = ?");
        try {
            $stmt->execute([$full_name, $username, $email, $role, $is_active, $id]);
            $_SESSION['success'] = 'Cập nhật người dùng thành công!';
            redirect('/users');
        } catch (\PDOException $e) {
            $_SESSION['error'] = 'Lỗi khi cập nhật: ' . $e->getMessage();
            redirect('/users/edit?id=' . $id);
        }
    }

    public function delete()
    {
        Auth::requireRole(['admin']);

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID người dùng!';
            redirect('/users');
        }

        // Không cho xóa chính mình
        if ($id == $_SESSION['user_id']) {
            $_SESSION['error'] = 'Bạn không thể tự xóa chính mình!';
            redirect('/users');
        }

        // Không cho xóa nếu chỉ còn 1 admin
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE role = 'admin' AND is_active = 1");
        $stmt->execute();
        $adminCount = $stmt->fetchColumn();

        $stmt = $db->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();

        if ($user && $user['role'] === 'admin' && $adminCount <= 1) {
            $_SESSION['error'] = 'Không thể xóa! Phải có ít nhất 1 Admin hoạt động!';
            redirect('/users');
        }

        $stmt = $db->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
        $stmt->execute([$id]);

        $_SESSION['success'] = 'Đã khóa tài khoản người dùng!';
        redirect('/users');
    }

    public function lock()
    {
        Auth::requireRole(['admin']);
        $id = $_GET['id'] ?? null;
        if (!$id || $id == $_SESSION['user_id']) {
            $_SESSION['error'] = 'Không thể khóa tài khoản này!';
            redirect('/users');
        }

        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
        $stmt->execute([$id]);

        $_SESSION['success'] = 'Đã khóa tài khoản thành công!';
        redirect('/users');
    }

    public function destroy()
    {
        Auth::requireRole(['admin']);
        $id = $_GET['id'] ?? null;
        if (!$id || $id == $_SESSION['user_id']) {
            $_SESSION['error'] = 'Không thể xóa tài khoản này!';
            redirect('/users');
        }

        $db = \App\Core\Database::getInstance()->getConnection();

        try {
            $db->beginTransaction();

            $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE role = 'admin' AND is_active = 1 AND id != ?");
            $stmt->execute([$id]);
            if ($stmt->fetchColumn() == 0) {
                $_SESSION['error'] = 'Không thể xóa! Phải giữ lại ít nhất 1 Admin!';
                redirect('/users');
            }

            $stmt = $db->prepare("SELECT COUNT(*) FROM incidents WHERE technician_id = ?");
            $stmt->execute([$id]);
            $incidentCount = $stmt->fetchColumn();

            $stmt = $db->prepare("SELECT COUNT(*) FROM maintenances WHERE technician_id = ?");
            $stmt->execute([$id]);
            $maintenanceCount = $stmt->fetchColumn();

            $stmt = $db->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
            $stmt->execute([$id]);
            $bookingCount = $stmt->fetchColumn();

            if ($incidentCount > 0 || $maintenanceCount > 0 || $bookingCount > 0) {
                $stmt = $db->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
                $stmt->execute([$id]);

                $db->commit();

                $msg = "Không thể xóa vĩnh viễn vì người dùng có dữ liệu liên quan!";
                $msg .= " Đã khóa tài khoản thay thế.";

                $_SESSION['warning'] = $msg;
                redirect('/users');
            }

            $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);

            $db->commit();

            $_SESSION['success'] = 'Đã xóa người dùng vĩnh viễn thành công!';
            redirect('/users');
        } catch (\Exception $e) {
            $db->rollBack();
            $_SESSION['error'] = 'Lỗi khi xóa người dùng: ' . $e->getMessage();
            redirect('/users');
        }
    }

    public function changePassword()
    {
        // Kiểm tra quyền: Admin có thể đổi mật khẩu bất kỳ ai, user thường chỉ đổi của mình
        $isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
        $currentUserId = $_SESSION['user_id'] ?? null;
        $targetUserId = $_POST['user_id'] ?? null;

        if (!$targetUserId) {
            $_SESSION['error'] = 'Thiếu thông tin người dùng!';
            redirect('/users');
        }

        // Nếu không phải admin và đổi mật khẩu người khác
        if (!$isAdmin && $currentUserId != $targetUserId) {
            $_SESSION['error'] = 'Bạn không có quyền đổi mật khẩu người khác!';
            redirect('/users');
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validate
        if (empty($newPassword) || empty($confirmPassword)) {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ thông tin!';
            redirect('/users');
        }

        if (strlen($newPassword) < 6) {
            $_SESSION['error'] = 'Mật khẩu mới phải có ít nhất 6 ký tự!';
            redirect('/users');
        }

        if ($newPassword !== $confirmPassword) {
            $_SESSION['error'] = 'Mật khẩu xác nhận không khớp!';
            redirect('/users');
        }

        $db = \App\Core\Database::getInstance()->getConnection();

        try {
            // Lấy thông tin user
            $stmt = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
            $stmt->execute([$targetUserId]);
            $user = $stmt->fetch();

            if (!$user) {
                $_SESSION['error'] = 'Không tìm thấy người dùng!';
                redirect('/users');
            }

            // Nếu không phải admin, phải xác thực mật khẩu hiện tại
            if (!$isAdmin) {
                if (empty($currentPassword)) {
                    $_SESSION['error'] = 'Vui lòng nhập mật khẩu hiện tại!';
                    redirect('/users');
                }

                if (!password_verify($currentPassword, $user['password_hash'])) {
                    $_SESSION['error'] = 'Mật khẩu hiện tại không đúng!';
                    redirect('/users');
                }
            }

            // Mã hóa mật khẩu mới
            $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);

            // Cập nhật mật khẩu
            $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $stmt->execute([$newPasswordHash, $targetUserId]);

            $_SESSION['success'] = 'Đổi mật khẩu thành công!';
            redirect('/users');
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Lỗi khi đổi mật khẩu: ' . $e->getMessage();
            redirect('/users');
        }
    }
}
