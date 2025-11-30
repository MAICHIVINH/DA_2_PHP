<?php
// app/controllers/MaintenanceController.php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\Maintenance;
use App\Models\Device;

class MaintenanceController
{
    public function index()
    {
        Auth::requireRole(['admin', 'technician']);

        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;

        $total = Maintenance::count($search);
        $pagination = \App\Core\Pagination::create($total, $perPage, $page);
        $maintenances = Maintenance::paginate($search, $page, $perPage);

        // Lấy danh sách thiết bị cho modal
        $devices = Device::all();

        view('maintenances/index', [
            'maintenances' => $maintenances,
            'pagination' => $pagination,
            'search' => $search,
            'devices' => $devices
        ]);
    }

    public function create()
    {
        Auth::requireRole(['admin', 'technician']);
        $devices = Device::all();
        view('maintenances/create', ['devices' => $devices]);
    }

    public function store()
    {
        Auth::requireRole(['admin', 'technician']);
        Maintenance::create($_POST);
        $_SESSION['success'] = 'Lên lịch bảo trì thành công!';
        redirect('/maintenances');
    }

    public function edit()
    {
        Auth::requireRole(['admin', 'technician']);

        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo json_encode(['error' => 'Thiếu ID']);
            exit;
        }

        $maintenance = Maintenance::find($id);
        if (!$maintenance) {
            echo json_encode(['error' => 'Không tìm thấy']);
            exit;
        }

        header('Content-Type: application/json');
        echo json_encode($maintenance);
        exit;
    }

    public function update()
    {
        Auth::requireRole(['admin', 'technician']);

        $id = $_POST['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID!';
            redirect('/maintenances');
            return;
        }

        $data = [
            'device_id' => $_POST['device_id'] ?? null,
            'maintenance_date' => $_POST['maintenance_date'] ?? null,
            'notes' => trim($_POST['notes'] ?? ''),
            'cost' => $_POST['cost'] ?? 0
        ];

        if (!$data['device_id'] || !$data['maintenance_date']) {
            $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin!';
            redirect('/maintenances');
            return;
        }

        Maintenance::update($id, $data);
        $_SESSION['success'] = 'Cập nhật lịch bảo trì thành công!';
        redirect('/maintenances');
    }

    public function delete()
    {
        Auth::requireRole(['admin', 'technician']);

        $id = $_POST['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID!';
            redirect('/maintenances');
            return;
        }

        $maintenance = Maintenance::find($id);
        if (!$maintenance) {
            $_SESSION['error'] = 'Không tìm thấy lịch bảo trì!';
            redirect('/maintenances');
            return;
        }

        Maintenance::delete($id);
        $_SESSION['success'] = 'Đã xóa lịch bảo trì thành công!';
        redirect('/maintenances');
    }

    public function start($id)
    {
        Auth::requireRole(['admin', 'technician']);
        Maintenance::updateStatus($id, 'in_progress');
        $_SESSION['success'] = 'Đã bắt đầu bảo trì!';
        redirect('/maintenances');
    }

    public function complete($id)
    {
        Auth::requireRole(['admin', 'technician']);
        Maintenance::updateStatus($id, 'completed');
        $_SESSION['success'] = 'Hoàn thành bảo trì!';
        redirect('/maintenances');
    }
}
