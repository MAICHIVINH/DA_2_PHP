<?php
// app/controllers/BookingController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Booking;

class BookingController
{

    public function index()
    {
        Auth::requireRole(['admin', 'technician', 'lecturer', 'student']);

        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 9;

        $total = Booking::countForCurrentUser($search);
        $pagination = \App\Core\Pagination::create($total, $perPage, $page);
        $bookings = Booking::paginateForCurrentUser($search, $page, $perPage);

        view('bookings/index', [
            'bookings' => $bookings,
            'pagination' => $pagination,
            'search' => $search
        ]);
    }

    public function show($id)
    {
        Auth::requireRole(['admin', 'technician', 'lecturer', 'student']);

        $booking = Booking::find($id);

        if (!$booking) {
            $_SESSION['error'] = 'Lịch đặt không tồn tại!';
            redirect('/bookings');
        }

        // Kiểm tra quyền xem: admin thấy tất cả, còn lại chỉ thấy của mình
        if (!in_array($_SESSION['role'], ['admin']) && $booking['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Bạn không có quyền xem lịch đặt này!';
            redirect('/bookings');
        }

        view('bookings/show', ['booking' => $booking]);
    }

    public function create()
    {
        Auth::requireRole(['admin', 'lecturer', 'student']);
        $db = \App\Core\Database::getInstance()->getConnection();
        $rooms = $db->query("SELECT * FROM rooms ORDER BY name")->fetchAll();
        view('bookings', ['rooms' => $rooms]);
    }

    public function store()
    {
        Auth::requireRole(['admin', 'lecturer', 'student']);
        $data = [
            'room_id'     => $_POST['room_id'] ?? null,
            'start_time'  => $_POST['start_time'] ?? null,
            'end_time'    => $_POST['end_time'] ?? null,
            'purpose'     => trim($_POST['purpose'] ?? '')
        ];

        if (!$data['room_id'] || !$data['start_time'] || !$data['end_time'] || !$data['purpose']) {
            $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin!';
            redirect('/bookings');
        }

        if (strtotime($data['end_time']) <= strtotime($data['start_time'])) {
            $_SESSION['error'] = 'Thời gian kết thúc phải sau thời gian bắt đầu!';
            redirect('/bookings');
        }

        if (Booking::hasConflict($data['room_id'], $data['start_time'], $data['end_time'])) {
            $_SESSION['error'] = 'Phòng đã có lịch vào thời gian này!';
            redirect('/bookings');
        }

        Booking::create($data);
        $_SESSION['success'] = 'Đặt phòng thành công! Đang chờ duyệt...';
        redirect('/bookings');
    }

    public function edit()
    {
        Auth::requireRole(['admin', 'lecturer', 'student']);
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID đặt phòng!';
            redirect('/bookings');
        }
        $booking = Booking::find($id);
        if (!$booking) {
            $_SESSION['error'] = 'Lịch đặt không tồn tại!';
            redirect('/bookings');
        }
        if (!$booking || ($booking['user_id'] != $_SESSION['user_id'] && !in_array($_SESSION['role'], ['admin', 'lecturer']))) {
            $_SESSION['error'] = 'Không có quyền sửa!';
            redirect('/bookings');
        }
        if (in_array($booking['status'], ['approved', 'rejected'])) {
            $_SESSION['error'] = 'Không thể sửa lịch đã được duyệt hoặc từ chối!';
            redirect('/bookings');
        }
        $db = \App\Core\Database::getInstance()->getConnection();
        $rooms = $db->query("SELECT * FROM rooms ORDER BY name")->fetchAll();
        view('bookings/edit', ['booking' => $booking, 'rooms' => $rooms]);
    }

    public function update()
    {
        Auth::requireRole(['admin', 'lecturer', 'student']);
        $id = $_POST['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID đặt phòng!';
            redirect('/bookings');
        }
        $booking = Booking::find($id);
        if (!$booking) {
            $_SESSION['error'] = 'Lịch đặt không tồn tại!';
            redirect('/bookings');
        }
        if (!$booking || ($booking['user_id'] != $_SESSION['user_id'] && !in_array($_SESSION['role'], ['admin', 'lecturer']))) {
            $_SESSION['error'] = 'Không có quyền!';
            redirect('/bookings');
        }
        // CẤM CẬP NHẬT NẾU ĐÃ APPROVED HOẶC REJECTED
        if (in_array($booking['status'], ['approved', 'rejected'])) {
            $_SESSION['error'] = 'Không thể sửa lịch đã được duyệt hoặc từ chối!';
            redirect('/bookings');
        }
        $data = [
            'room_id'     => $_POST['room_id'],
            'start_time'  => $_POST['start_time'],
            'end_time'    => $_POST['end_time'],
            'purpose'     => trim($_POST['purpose'])
        ];

        if (Booking::hasConflict($data['room_id'], $data['start_time'], $data['end_time'], $id)) {
            $_SESSION['error'] = 'Xung đột lịch!';
            redirect("/bookings");
        }

        Booking::update($id, $data);
        $_SESSION['success'] = 'Cập nhật thành công! Chờ duyệt lại...';
        redirect('/bookings');
    }

    public function approve()
    {
        Auth::requireRole(['admin', 'lecturer']);
        $id = $_GET['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID đặt phòng!';
            redirect('/bookings');
        }
        Booking::approve($id, $_SESSION['user_id']);
        $_SESSION['success'] = 'Đã duyệt đặt phòng!';
        redirect('/bookings');
    }

    public function reject()
    {
        Auth::requireRole(['admin', 'lecturer']);
        $id = $_GET['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID đặt phòng!';
            redirect('/bookings');
        }
        Booking::reject($id, $_SESSION['user_id']);
        $_SESSION['success'] = 'Đã từ chối đặt phòng!';
        redirect('/bookings');
    }

    public function cancel()
    {
        Auth::requireRole(['admin', 'lecturer', 'student']);
        $id = $_GET['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID đặt phòng!';
            redirect('/bookings');
        }
        $booking = Booking::find($id);

        if (!$booking) {
            $_SESSION['error'] = 'Lịch đặt không tồn tại!';
            redirect('/bookings');
        }

        // Chỉ người đặt mới được hủy
        if ($booking['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Bạn không có quyền hủy lịch đặt này!';
            redirect('/bookings');
        }

        // Chỉ hủy được khi còn pending hoặc approved
        if (!in_array($booking['status'], ['pending'])) {
            $_SESSION['error'] = 'Không thể hủy lịch đặt này!';
            redirect('/bookings');
        }

        Booking::cancel($id);
        $_SESSION['success'] = 'Đã hủy đặt phòng thành công!';
        redirect('/bookings');
    }

    public function delete()
    {
        Auth::requireRole(['admin', 'lecturer', 'student']);
        $id = $_GET['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID đặt phòng!';
            redirect('/bookings');
        }
        $booking = Booking::find($id);

        if (!$booking) {
            $_SESSION['error'] = 'Lịch đặt không tồn tại!';
            redirect('/bookings');
        }

        if ($booking['user_id'] == $_SESSION['user_id'] || in_array($_SESSION['role'], ['admin'])) {
            Booking::delete($id);
            $_SESSION['success'] = 'Đã xóa đặt phòng!';
        } else {
            $_SESSION['error'] = 'Bạn không có quyền xóa lịch đặt này!';
        }

        redirect('/bookings');
    }

    public function calendar()
    {
        Auth::requireRole(['admin', 'lecturer', 'student', 'technician']);
        view('bookings/calendar');
    }

    public function getEvents()
    {
        Auth::requireRole(['admin', 'lecturer', 'student', 'technician']);
        header('Content-Type: application/json');
        $bookings = Booking::all();
        $events = [];
        foreach ($bookings as $b) {
            $color = $b['status'] === 'approved' ? '#28a745' : ($b['status'] === 'rejected' ? '#dc3545' : '#ffc107');
            $events[] = [
                'title' => $b['room_name'] . ' - ' . $b['purpose'],
                'start' => $b['start_time'],
                'end'   => $b['end_time'],
                'color' => $color
            ];
        }
        echo json_encode($events);
        exit;
    }
}
