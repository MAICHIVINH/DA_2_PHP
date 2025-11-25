<?php
// app/controllers/DeviceController.php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\Device;
use App\Core\CloudinaryUploader;

class DeviceController
{
    public function index()
    {
        Auth::requireRole(['admin', 'technician', 'lecturer', 'student']);

        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 3;

        $total = Device::count($search);
        $pagination = \App\Core\Pagination::create($total, $perPage, $page);
        $devices = Device::paginate($search, $page, $perPage);

        view('devices/index', [
            'devices' => $devices,
            'pagination' => $pagination,
            'search' => $search
        ]);
    }

    public function create()
    {
        Auth::requireRole(['admin', 'technician']);
        view('devices/create');
    }

    public function store()
    {
        Auth::requireRole(['admin', 'technician']);
        $data = $_POST;

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $result = CloudinaryUploader::upload($_FILES['photo']);
            $data['photo_url'] = $result['secure_url'] ?? null;
            $data['cloudinary_id'] = $result['public_id'] ?? null;
        }

        Device::create($data);
        $_SESSION['success'] = 'Thêm thiết bị thành công!';
        redirect('/devices');
    }

    public function edit()
    {
        Auth::requireRole(['admin', 'technician']);

        $id = $_GET['id'] ?? null;  // ← LẤY ID TỪ QUERY STRING
        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID thiết bị!';
            redirect('/devices');
        }

        $device = Device::find($id);
        if (!$device) {
            $_SESSION['error'] = 'Thiết bị không tồn tại!';
            redirect('/devices');
        }

        view('devices/edit', ['device' => $device]);
    }

    public function update()
    {
        Auth::requireRole(['admin', 'technician']);

        $id = $_POST['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID thiết bị!';
            redirect('/devices');
        }

        $data = $_POST;

        // === CHỈ upload ảnh mới NẾU có file được chọn ===
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            // Có ảnh mới → upload lên Cloudinary
            $result = CloudinaryUploader::upload($_FILES['photo']);
            $data['photo_url']       = $result['secure_url'] ?? null;
            $data['cloudinary_id']   = $result['public_id'] ?? null;
        }
        // Nếu KHÔNG có ảnh mới → giữ nguyên ảnh cũ → KHÔNG ghi đè photo_url & cloudinary_id

        Device::update($id, $data);
        $_SESSION['success'] = 'Cập nhật thiết bị thành công!';
        redirect('/devices');
    }

    public function show($id)
    {
        Auth::requireRole(['admin', 'technician', 'lecturer', 'student']);
        $device = Device::find($id);
        if (!$device) {
            $_SESSION['error'] = 'Thiết bị không tồn tại!';
            redirect('/devices');
        }
        view('devices/show', ['device' => $device]);
    }

    public function delete()
    {
        Auth::requireRole(['admin', 'technician']);

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID thiết bị!';
            redirect('/devices');
        }

        Device::delete($id);
        $_SESSION['success'] = 'Xóa thiết bị thành công!';
        redirect('/devices');
    }
}
