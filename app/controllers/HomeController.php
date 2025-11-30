<?php
// app/controllers/HomeController.php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Room;
use App\Models\Device;
use App\Models\Booking;
use App\Models\Incident;
use App\Models\ExcelLog;

class HomeController
{
    public function index()
    {
        Auth::requireRole(['admin', 'technician', 'lecturer', 'student']);

        $user = [
            'full_name' => $_SESSION['user_name'] ?? 'Người dùng',
            'username'  => $_SESSION['username'] ?? $_SESSION['user_name'] ?? 'user',
            'role'      => $_SESSION['role'] ?? 'guest'
        ];

        $role = $_SESSION['role'];

        $totalDevices = Device::count();

        if (in_array($role, ['admin', 'lecturer', 'technician', 'student'])) {
            $totalRooms        = Room::count();
            $totalBookings     = Booking::countAll();
            $pendingBookings   = Booking::countByStatus('pending');
            $approvedBookings  = Booking::countByStatus('approved');
            $rejectedBookings  = Booking::countByStatus('rejected');
        }

        if ($role === 'student') {
            $myBookings  = Booking::countByUser($_SESSION['user_id']);
            $myPending   = Booking::countByUserAndStatus($_SESSION['user_id'], 'pending');
            $myApproved  = Booking::countByUserAndStatus($_SESSION['user_id'], 'approved');
        }

        if (in_array($role, ['admin', 'technician', 'lecturer', 'student'])) {
            $totalIncidents       = Incident::countAll();
            $newIncidents         = Incident::countByStatus('new');
            $inProgressIncidents  = Incident::countByStatus('in_progress');
            $resolvedIncidents    = Incident::countByStatus('resolved');

            if ($role === 'technician') {
                $myAssignedIncidents  = Incident::countByTechnician($_SESSION['user_id']);
                $myResolvedIncidents  = Incident::countResolvedByTechnician($_SESSION['user_id']);
            }
        }

        view('dashboard/index', [
            'user'                  => $user,
            'role'                  => $role,

            // Admin & Lecturer
            'totalRooms'            => $totalRooms ?? null,
            'totalBookings'         => $totalBookings ?? null,
            'pendingBookings'       => $pendingBookings ?? null,
            'approvedBookings'      => $approvedBookings ?? null,
            'rejectedBookings'      => $rejectedBookings ?? null,

            // Student
            'myBookings'            => $myBookings ?? null,
            'myPending'             => $myPending ?? null,
            'myApproved'            => $myApproved ?? null,

            // Technician
            'totalDevices'          => $totalDevices,
            'totalIncidents'        => $totalIncidents ?? null,
            'newIncidents'          => $newIncidents ?? null,
            'inProgressIncidents'   => $inProgressIncidents ?? null,
            'resolvedIncidents'     => $resolvedIncidents ?? null,
            'myAssignedIncidents'   => $myAssignedIncidents ?? null,
            'myResolvedIncidents'   => $myResolvedIncidents ?? null,
        ]);
    }

    public function export()
    {
        Auth::requireRole(['admin', 'technician']);

        // Xóa tất cả output buffer
        while (ob_get_level()) {
            ob_end_clean();
        }

        // Bắt đầu output buffering mới
        ob_start();

        $role = $_SESSION['role'];

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

        // =============== SHEET 1: THỐNG KÊ TỔNG QUAN ===============
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Thống kê tổng quan');

        $row = 1;

        // Header chính
        $sheet1->setCellValue("A$row", 'BÁO CÁO THỐNG KÊ HỆ THỐNG');
        $sheet1->mergeCells("A$row:D$row");
        $sheet1->getStyle("A$row")->getFont()->setBold(true)->setSize(16);
        $sheet1->getStyle("A$row")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $row += 2;

        $sheet1->setCellValue("A$row", 'Ngày xuất:');
        $sheet1->setCellValue("B$row", date('d/m/Y H:i:s'));
        $sheet1->setCellValue("A" . ($row + 1), 'Người xuất:');
        $sheet1->setCellValue("B" . ($row + 1), $_SESSION['user_name'] ?? 'Admin');
        $row += 3;

        // Thống kê cơ bản
        if ($role === 'admin') {
            $sheet1->setCellValue("A$row", 'CHỈ SỐ TỔNG QUAN');
            $sheet1->getStyle("A$row")->getFont()->setBold(true)->setSize(14);
            $row++;

            $stats = [
                ['Tổng số phòng', Room::count()],
                ['Tổng thiết bị', Device::count()],
                ['Tổng lượt đặt phòng', Booking::countAll()],
                ['Đặt phòng chờ duyệt', Booking::countByStatus('pending')],
                ['Đặt phòng đã duyệt', Booking::countByStatus('approved')],
                ['Đặt phòng bị từ chối', Booking::countByStatus('rejected')],
                ['', ''],
                ['Tổng báo lỗi thiết bị', Incident::countAll()],
                ['Báo lỗi chờ xử lý', Incident::countByStatus('new')],
                ['Báo lỗi đang xử lý', Incident::countByStatus('in_progress')],
                ['Báo lỗi đã xử lý', Incident::countByStatus('resolved')],
            ];

            $sheet1->setCellValue("A$row", 'Chỉ số');
            $sheet1->setCellValue("B$row", 'Số lượng');
            $sheet1->getStyle("A$row:B$row")->getFont()->setBold(true);
            $sheet1->getStyle("A$row:B$row")->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF4472C4');
            $sheet1->getStyle("A$row:B$row")->getFont()->getColor()->setARGB('FFFFFFFF');
            $row++;

            foreach ($stats as $stat) {
                $sheet1->setCellValue("A$row", $stat[0]);
                $sheet1->setCellValue("B$row", $stat[1]);
                if (empty($stat[0])) {
                    $sheet1->getStyle("A$row:B$row")->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('FFE7E6E6');
                }
                $row++;
            }
        }

        if ($role === 'technician') {
            $sheet1->setCellValue("A$row", 'CÔNG VIỆC KỸ THUẬT VIÊN');
            $sheet1->getStyle("A$row")->getFont()->setBold(true)->setSize(14);
            $row++;

            $stats = [
                ['Tổng thiết bị', Device::count()],
                ['Tổng báo lỗi', Incident::countAll()],
                ['Chờ xử lý', Incident::countByStatus('new')],
                ['Đang xử lý', Incident::countByStatus('in_progress')],
                ['Đã xử lý', Incident::countByStatus('resolved')],
                ['Tôi nhận xử lý', Incident::countByTechnician($_SESSION['user_id'])],
                ['Tôi đã xử lý', Incident::countResolvedByTechnician($_SESSION['user_id'])],
            ];

            $sheet1->setCellValue("A$row", 'Chỉ số');
            $sheet1->setCellValue("B$row", 'Số lượng');
            $sheet1->getStyle("A$row:B$row")->getFont()->setBold(true);
            $sheet1->getStyle("A$row:B$row")->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF4472C4');
            $sheet1->getStyle("A$row:B$row")->getFont()->getColor()->setARGB('FFFFFFFF');
            $row++;

            foreach ($stats as $stat) {
                $sheet1->setCellValue("A$row", $stat[0]);
                $sheet1->setCellValue("B$row", $stat[1]);
                $row++;
            }
        }

        $sheet1->getColumnDimension('A')->setWidth(30);
        $sheet1->getColumnDimension('B')->setWidth(20);

        // =============== SHEET 2: DANH SÁCH THIẾT BỊ ===============
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Danh sách thiết bị');

        $devices = Device::all();

        $headers = ['Mã tài sản', 'Serial', 'Model', 'Loại', 'Phòng', 'Vị trí', 'Trạng thái', 'Ngày mua', 'Bảo hành đến', 'Ghi chú'];
        foreach ($headers as $col => $header) {
            $sheet2->setCellValueByColumnAndRow($col + 1, 1, $header);
        }

        $headerStyle = $sheet2->getStyle('A1:J1');
        $headerStyle->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
        $headerStyle->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF4472C4');

        $row = 2;
        foreach ($devices as $d) {
            $sheet2->setCellValue("A$row", $d['asset_tag']);
            $sheet2->setCellValue("B$row", $d['serial_number'] ?? '');
            $sheet2->setCellValue("C$row", $d['model'] ?? '');
            $sheet2->setCellValue("D$row", $d['type_name'] ?? '');
            $sheet2->setCellValue("E$row", $d['room_name'] ?? 'Chưa gắn');
            $sheet2->setCellValue("F$row", $d['assigned_slot'] ?? '');
            $sheet2->setCellValue("G$row", ucfirst($d['device_status']));
            $sheet2->setCellValue("H$row", $d['purchase_date'] ? date('d/m/Y', strtotime($d['purchase_date'])) : '');
            $sheet2->setCellValue("I$row", $d['warranty_end'] ? date('d/m/Y', strtotime($d['warranty_end'])) : '');
            $sheet2->setCellValue("J$row", $d['notes'] ?? '');
            $row++;
        }

        foreach (range('A', 'J') as $col) {
            $sheet2->getColumnDimension($col)->setAutoSize(true);
        }

        // =============== SHEET 3: DANH SÁCH BÁO LỖI ===============
        if (in_array($role, ['admin', 'technician'])) {
            $sheet3 = $spreadsheet->createSheet();
            $sheet3->setTitle('Báo lỗi thiết bị');

            $incidents = Incident::all();

            $headers = ['ID', 'Thiết bị', 'Phòng', 'Người báo', 'Mô tả', 'Trạng thái', 'Kỹ thuật viên', 'Ngày báo', 'Ngày xử lý'];
            foreach ($headers as $col => $header) {
                $sheet3->setCellValueByColumnAndRow($col + 1, 1, $header);
            }

            $headerStyle = $sheet3->getStyle('A1:I1');
            $headerStyle->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
            $headerStyle->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFFF6B6B');

            $row = 2;
            foreach ($incidents as $inc) {
                $sheet3->setCellValue("A$row", $inc['id']);
                $sheet3->setCellValue("B$row", $inc['asset_tag'] ?? 'N/A');
                $sheet3->setCellValue("C$row", $inc['room_name'] ?? 'N/A');
                $sheet3->setCellValue("D$row", $inc['reporter_name'] ?? 'N/A');
                $sheet3->setCellValue("E$row", $inc['description'] ?? '');
                $sheet3->setCellValue("F$row", ucfirst($inc['status']));
                $sheet3->setCellValue("G$row", $inc['technician_name'] ?? 'Chưa gán');
                $sheet3->setCellValue("H$row", $inc['reported_at'] ? date('d/m/Y H:i', strtotime($inc['reported_at'])) : '');
                $sheet3->setCellValue("I$row", $inc['resolved_at'] ? date('d/m/Y H:i', strtotime($inc['resolved_at'])) : '');
                $row++;
            }

            foreach (range('A', 'I') as $col) {
                $sheet3->getColumnDimension($col)->setAutoSize(true);
            }
        }

        // Filename và headers
        $filename = 'Bao_Cao_Dashboard_' . date('Ymd_His') . '.xlsx';

        ExcelLog::log('export', $filename, $_SESSION['user_id'], count($devices), count($devices), 0);

        // Xóa output buffer trước khi gửi file
        if (ob_get_contents()) ob_end_clean();

        // Set headers
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: cache, must-revalidate');
        header('Pragma: public');

        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');
        exit;
    }
}
