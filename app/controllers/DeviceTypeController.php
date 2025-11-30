<?php
// app/controllers/DeviceTypeController.php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\DeviceType;

class DeviceTypeController
{
    public function index()
    {
        Auth::requireRole(['admin', 'technician']);
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 3;

        $total = DeviceType::count($search);
        $pagination = \App\Core\Pagination::create($total, $perPage, $page);
        $deviceTypes = DeviceType::paginate($search, $page, $perPage);

        view('device_types/index', [
            'deviceTypes' => $deviceTypes,
            'pagination' => $pagination,
            'search' => $search
        ]);
    }

    public function store()
    {
        Auth::requireRole(['admin']);

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? '')
        ];

        // Validation
        if (empty($data['name'])) {
            $_SESSION['error'] = 'Vui lòng nhập tên loại thiết bị!';
            redirect('/device-types');
            return;
        }

        // Kiểm tra trùng tên
        if (DeviceType::existsByName($data['name'])) {
            $_SESSION['error'] = 'Loại thiết bị này đã tồn tại!';
            redirect('/device-types');
            return;
        }

        DeviceType::create($data);
        $_SESSION['success'] = 'Thêm loại thiết bị thành công!';
        redirect('/device-types');
    }

    public function update()
    {
        Auth::requireRole(['admin']);

        $id = $_POST['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID loại thiết bị!';
            redirect('/device-types');
            return;
        }

        $deviceType = DeviceType::find($id);

        if (!$deviceType) {
            $_SESSION['error'] = 'Không tìm thấy loại thiết bị!';
            redirect('/device-types');
            return;
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? '')
        ];

        if (empty($data['name'])) {
            $_SESSION['error'] = 'Vui lòng nhập tên loại thiết bị!';
            redirect('/device-types');
            return;
        }

        // Kiểm tra trùng tên (trừ chính nó)
        if (DeviceType::existsByName($data['name'], $id)) {
            $_SESSION['error'] = 'Loại thiết bị này đã tồn tại!';
            redirect('/device-types');
            return;
        }

        DeviceType::update($id, $data);
        $_SESSION['success'] = 'Cập nhật loại thiết bị thành công!';
        redirect('/device-types');
    }

    public function delete()
    {
        Auth::requireRole(['admin']);

        $id = $_GET['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID loại thiết bị!';
            redirect('/device-types');
            return;
        }

        $deviceType = DeviceType::find($id);

        if (!$deviceType) {
            $_SESSION['error'] = 'Không tìm thấy loại thiết bị!';
            redirect('/device-types');
            return;
        }

        // Kiểm tra số lượng thiết bị liên quan
        $relatedData = DeviceType::getRelatedData($id);

        if ($relatedData['total'] > 0) {
            // Có dữ liệu liên quan, yêu cầu xác nhận
            $_SESSION['confirm_delete'] = [
                'id' => $id,
                'type_name' => $deviceType['name'],
                'related_data' => $relatedData
            ];
            redirect('/device-types');
            return;
        }

        // Không có dữ liệu liên quan, xóa trực tiếp
        DeviceType::delete($id);
        $_SESSION['success'] = 'Đã xóa loại thiết bị thành công!';
        redirect('/device-types');
    }
}
