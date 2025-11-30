<?php
// app/controllers/IncidentController.php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\Incident;
use App\Models\Device;

class IncidentController
{
    public function index()
    {
        Auth::requireRole(['admin', 'technician', 'lecturer', 'student']);

        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 3;

        $total = Incident::count($search);
        $pagination = \App\Core\Pagination::create($total, $perPage, $page);
        $incidents = Incident::paginate($search, $page, $perPage);
        $devices = \App\Models\Device::all();


        view('incidents/index', [
            'incidents' => $incidents,
            'pagination' => $pagination,
            'search' => $search,
            'devices' => $devices
        ]);
    }

    public function create()
    {
        Auth::requireRole(['admin', 'lecturer', 'student']);
        $devices = Device::all();
        view('incidents/create', ['devices' => $devices]);
    }

    public function store()
    {
        Auth::requireRole(['admin', 'lecturer', 'student']);
        $data = [
            'device_id' => $_POST['device_id'],
            'title' => trim($_POST['title']),
            'description' => trim($_POST['description']),
            'severity' => $_POST['severity']
        ];
        Incident::create($data);
        $_SESSION['success'] = 'Báo lỗi thành công!';
        redirect('/incidents');
    }

    public function show($id)
    {
        Auth::requireRole(['admin', 'technician', 'lecturer', 'student']);
        
        $incident = Incident::findById($id);
        
        if (!$incident) {
            $_SESSION['error'] = 'Không tìm thấy báo lỗi!';
            redirect('/incidents');
        }

        view('incidents/show', ['incident' => $incident]);
    }

    public function assign($id)
    {
        Auth::requireRole(['admin', 'technician']);
        Incident::assign($id, $_SESSION['user_id']);
        $_SESSION['success'] = 'Đã nhận xử lý lỗi!';
        redirect('/incidents');
    }

    public function resolve($id)
    {
        Auth::requireRole(['admin', 'technician']);
        Incident::resolve($id);
        $_SESSION['success'] = 'Đã xử lý xong lỗi!';
        redirect('/incidents');
    }

     public function delete($id)
    {
        Auth::requireRole(['admin', 'technician']);
        
        $incident = Incident::findById($id);
        
        if (!$incident) {
            $_SESSION['error'] = 'Không tìm thấy báo lỗi!';
            redirect('/incidents');
            return;
        }

        Incident::delete($id);
        $_SESSION['success'] = 'Đã xóa báo lỗi thành công!';
        redirect('/incidents');
    }
}
