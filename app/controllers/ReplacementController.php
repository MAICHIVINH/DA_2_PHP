<?php
// app/controllers/ReplacementController.php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\Replacement;
use App\Models\Device;
use App\Models\Room;

class ReplacementController
{
    public function index()
    {
        Auth::requireRole(['admin', 'technician']);

        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 3;

        $total = Replacement::count($search);
        $pagination = \App\Core\Pagination::create($total, $perPage, $page);
        $replacements = Replacement::paginate($search, $page, $perPage);

        $rooms = Room::getAllExceptWarehouse();
        $warehouseDevices = Device::getWarehouseDevices();

        view('replacements/index', [
            'replacements' => $replacements,
            'pagination' => $pagination,
            'search' => $search,
            'rooms' => $rooms,
            'warehouseDevices' => $warehouseDevices
        ]);
    }

    public function create()
    {
        Auth::requireRole(['admin', 'technician']);

        // Lấy tất cả phòng (trừ kho)
        $rooms = Room::getAllExceptWarehouse();

        // Lấy thiết bị trong kho (room_id = 6, status = active)
        $warehouseDevices = Device::getWarehouseDevices();

        view('replacements/create', [
            'rooms' => $rooms,
            'warehouseDevices' => $warehouseDevices
        ]);
    }

    public function getDevicesByRoom()
    {
        Auth::requireRole(['admin', 'technician']);

        $roomId = $_GET['room_id'] ?? null;
        if (!$roomId) {
            echo json_encode(['error' => 'room_id is required']);
            exit;
        }

        $devices = Device::getByRoom($roomId);
        header('Content-Type: application/json');
        echo json_encode($devices);
        exit;
    }

    public function store()
    {
        Auth::requireRole(['admin', 'technician']);

        $data = [
            'room_id' => $_POST['room_id'] ?? null,
            'old_device_id' => $_POST['old_device_id'] ?? null,
            'new_device_id' => $_POST['new_device_id'] ?? null,
            'reason' => trim($_POST['reason'] ?? ''),
            'notes' => trim($_POST['notes'] ?? '')
        ];

        // Validation
        if (!$data['room_id'] || !$data['old_device_id'] || !$data['new_device_id']) {
            $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin!';
            redirect('/replacements');
            return;
        }

        if ($data['old_device_id'] === $data['new_device_id']) {
            $_SESSION['error'] = 'Không thể thay thế cùng một thiết bị!';
            redirect('/replacements');
            return;
        }

        if (empty($data['reason'])) {
            $_SESSION['error'] = 'Vui lòng nhập lý do thay thế!';
            redirect('/replacements');
            return;
        }

        Replacement::create($data);
        redirect('/replacements');
    }

    public function delete()
    {
        Auth::requireRole(['admin', 'technician']);

        $id = $_GET['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID lịch sử thay thế!';
            redirect('/replacements');
            return;
        }

        $replacement = Replacement::find($id);

        if (!$replacement) {
            $_SESSION['error'] = 'Không tìm thấy lịch sử thay thế!';
            redirect('/replacements');
            return;
        }

        Replacement::delete($id);
        $_SESSION['success'] = 'Đã xóa lịch sử thay thế thành công!';
        redirect('/replacements');
    }
}
