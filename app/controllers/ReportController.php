<?php
// app/controllers/ReportController.php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\Device;
use App\Models\ExcelLog;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Exception;

class ReportController
{
    public function importDevices()
    {
        Auth::requireRole(['admin', 'technician']);
        view('reports/import_devices');
    }

    public function importDevicesStore()
    {
        Auth::requireRole(['admin', 'technician']);

        if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== 0) {
            $_SESSION['error'] = 'Vui lòng chọn file Excel!';
            redirect('/reports/import-devices');
        }

        $file = $_FILES['excel_file']['tmp_name'];
        $spreadsheet = IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $success = 0;
        $errors = [];
        $row_num = 2; // Bỏ qua header

        foreach ($rows as $index => $row) {
            if ($index == 0) continue; // Bỏ qua dòng header
            $row_num = $index + 2;

            try {
                // Kiểm tra bắt buộc
                if (empty(trim($row[0]))) {
                    $errors[] = "Dòng $row_num: Thiếu Mã tài sản (Asset Tag)";
                    continue;
                }

                $data = [
                    'asset_tag' => trim($row[0]),
                    'serial_number' => trim($row[1] ?? ''),
                    'model' => trim($row[2] ?? ''),
                    'device_type_id' => $this->getDeviceTypeId(trim($row[3] ?? '')),
                    'room_id' => $this->getRoomId(trim($row[4] ?? '')),
                    'assigned_slot' => trim($row[5] ?? ''),
                    'device_status' => in_array(strtolower($row[6] ?? ''), ['active', 'maintenance', 'retired', 'lost']) ? strtolower($row[6]) : 'active',
                    'purchase_date' => $this->convertDate($row[7] ?? ''),
                    'warranty_end'   => $this->convertDate($row[8] ?? ''),
                    'notes' => trim($row[9] ?? '')
                ];

                Device::create($data);
                $success++;
            } catch (\Exception $e) {
                $errors[] = "Dòng $row_num: " . $e->getMessage();
            }
        }

        // Ghi log
        ExcelLog::log(
            'import',
            'devices',
            $_FILES['excel_file']['name'],
            $_SESSION['user_id'],
            count($rows) - 1,
            $success,
            count($errors),
            implode("\n", array_slice($errors, 0, 10)) . (count($errors) > 10 ? "\n...và " . (count($errors) - 10) . " lỗi khác" : "")
        );

        if ($success > 0) {
            $_SESSION['success'] = "Nhập thành công $success thiết bị!";
        }
        if ($errors) {
            $_SESSION['error'] = "Có " . count($errors) . " lỗi! Xem chi tiết trong log.";
        }
        redirect('/devices');
    }

    private function getDeviceTypeId($name)
    {
        if (empty($name)) return null;
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT id FROM device_types WHERE LOWER(name) = LOWER(?)");
        $stmt->execute([$name]);
        $id = $stmt->fetchColumn();
        return $id ?: null;
    }

    private function getRoomId($name)
    {
        if (empty($name)) return null;
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT id FROM rooms WHERE LOWER(name) = LOWER(?)");
        $stmt->execute([$name]);
        $id = $stmt->fetchColumn();
        return $id ?: null;
    }
    public function exportDevices()
    {
        Auth::requireRole(['admin', 'technician']);

        if (ob_get_length()) ob_clean();

        $devices = Device::all();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Danh sách thiết bị');

        // Header
        $headers = ['Mã tài sản', 'Serial', 'Model', 'Loại thiết bị', 'Phòng', 'Vị trí', 'Trạng thái', 'Ngày mua', 'Hết bảo hành', 'Ghi chú', 'Link ảnh'];
        foreach ($headers as $col => $header) {
            $sheet->setCellValueByColumnAndRow($col + 1, 1, $header);
        }

        // Style header
        $headerStyle = $sheet->getStyle('A1:K1');
        $headerStyle->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
        $headerStyle->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF4472C4');

        // Data
        $row = 2;
        foreach ($devices as $d) {
            $sheet->setCellValue("A$row", $d['asset_tag']);
            $sheet->setCellValue("B$row", $d['serial_number'] ?? '');
            $sheet->setCellValue("C$row", $d['model'] ?? '');
            $sheet->setCellValue("D$row", $d['type_name'] ?? '');
            $sheet->setCellValue("E$row", $d['room_name'] ?? 'Chưa gắn');
            $sheet->setCellValue("F$row", $d['assigned_slot'] ?? '');
            $sheet->setCellValue("G$row", ucfirst($d['device_status']));
            $sheet->setCellValue("H$row", $d['purchase_date'] ? date('d/m/Y', strtotime($d['purchase_date'])) : '');
            $sheet->setCellValue("I$row", $d['warranty_end'] ? date('d/m/Y', strtotime($d['warranty_end'])) : '');
            $sheet->setCellValue("J$row", $d['notes'] ?? '');
            $sheet->setCellValue("K$row", $d['photo_url'] ?? '');
            $row++;
        }

        // Tự động co giãn cột
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'Danh_Sach_Thiet_Bi_' . date('Ymd_His') . '.xlsx';

        // Ghi log
        ExcelLog::log('export', 'devices', $filename, $_SESSION['user_id'], count($devices), count($devices), 0);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');
        header('Expires: 0');

        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');
        exit;
    }

    private function convertDate($value)
    {
        if ($value === null || $value === '' || $value === 0) return null;

        if (is_numeric($value)) {
            try {
                $unixTimestamp = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToTimestamp($value);
                return date('Y-m-d', $unixTimestamp);
            } catch (Exception $e) {
                return null;
            }
        }

        if (is_string($value)) {
            $value = trim($value);

            $formats = [
                'd/m/Y',
                'd-m-Y',
                'd.m.Y',     // Việt Nam
                'j/n/Y',
                'j.n.Y',
                'm/d/Y',
                'm-d-Y',
                'm.d.Y',     // Mỹ (tháng-ngày-năm)
                'Y-m-d',
                'd/m/y'
            ];

            foreach ($formats as $format) {
                $date = \DateTime::createFromFormat($format, $value);
                if ($date && $date->format($format) === $value) {
                    return $date->format('Y-m-d');
                }
            }
        }

        return null;
    }
}
