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
        Auth::requireRole(['admin','technician']);
        $maintenances = Maintenance::all();
        view('maintenances/index', ['maintenances' => $maintenances]);
    }

    public function create()
    {
        Auth::requireRole(['admin','technician']);
        $devices = Device::all();
        view('maintenances/create', ['devices' => $devices]);
    }

    public function store()
    {
        Auth::requireRole(['admin','technician']);
        Maintenance::create($_POST);
        $_SESSION['success'] = 'Lên lịch bảo trì thành công!';
        redirect('/maintenances');
    }

    public function start($id)
    {
        Auth::requireRole(['admin','technician']);
        Maintenance::updateStatus($id, 'in_progress');
        $_SESSION['success'] = 'Đã bắt đầu bảo trì!';
        redirect('/maintenances');
    }

    public function complete($id)
    {
        Auth::requireRole(['admin','technician']);
        Maintenance::updateStatus($id, 'completed');
        $_SESSION['success'] = 'Hoàn thành bảo trì!';
        redirect('/maintenances');
    }
}