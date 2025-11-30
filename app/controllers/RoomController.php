<?php
// app/controllers/RoomController.php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\Room;

class RoomController
{
    public function index()
    {
        Auth::requireRole(['admin', 'technician']);

        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;

        $total = Room::count($search);
        $pagination = \App\Core\Pagination::create($total, $perPage, $page);
        $rooms = Room::paginate($search, $page, $perPage);

        view('rooms/index', [
            'rooms' => $rooms,
            'pagination' => $pagination,
            'search' => $search
        ]);
    }

    public function create()
    {
        Auth::requireRole(['admin']);
        view('rooms/create');
    }

    public function store()
    {
        Auth::requireRole(['admin']);
        $name = trim($_POST['name'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $capacity = intval($_POST['capacity'] ?? 0);
        $description = trim($_POST['description'] ?? '');

        if (!$name || !$capacity) {
            $_SESSION['error'] = 'Vui lòng nhập tên phòng và sức chứa!';
            redirect('/rooms/create');
        }

        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO rooms (name, location, capacity, description) VALUES (?, ?, ?, ?)");
        try {
            $stmt->execute([$name, $location, $capacity, $description]);
            $_SESSION['success'] = 'Thêm phòng thành công!';
            redirect('/rooms');
        } catch (\PDOException $e) {
            $_SESSION['error'] = 'Lỗi khi lưu phòng: ' . $e->getMessage();
            redirect('/rooms/create');
        }
    }

    public function update()
    {
        Auth::requireRole(['admin']);

        $id = $_POST['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID phòng!';
            redirect('/rooms');
        }

        $name = trim($_POST['name'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $capacity = intval($_POST['capacity'] ?? 0);
        $description = trim($_POST['description'] ?? '');

        if (!$name || !$capacity) {
            $_SESSION['error'] = 'Vui lòng nhập tên phòng và sức chứa!';
            redirect('/rooms/edit?id=' . $id);
        }

        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE rooms SET name = ?, location = ?, capacity = ?, description = ? WHERE id = ?");
        try {
            $stmt->execute([$name, $location, $capacity, $description, $id]);
            $_SESSION['success'] = 'Cập nhật phòng thành công!';
            redirect('/rooms');
        } catch (\PDOException $e) {
            $_SESSION['error'] = 'Lỗi: ' . $e->getMessage();
            redirect('/rooms/edit?id=' . $id);
        }
    }

    public function edit()
    {
        Auth::requireRole(['admin']);
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID phòng!';
            redirect('/rooms');
        }
        $room = Room::find($id);
        if (!$room) {
            $_SESSION['error'] = 'Phòng không tồn tại!';
            redirect('/rooms');
        }
        view('rooms/edit', ['room' => $room]);
    }

    public function delete($id)
    {
        Auth::requireRole(['admin']);
        Room::delete($id);
        $_SESSION['success'] = 'Xóa phòng thành công!';
        redirect('/rooms');
    }
}
