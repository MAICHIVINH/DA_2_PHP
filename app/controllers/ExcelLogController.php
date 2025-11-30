<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Models\ExcelLog;

class ExcelLogController
{
    public function index()
    {
        Auth::requireRole(['admin']);
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 6;
        $total = ExcelLog::count();
        $pagination = \App\Core\Pagination::create($total, $perPage, $page);
        $logs = ExcelLog::paginate($page, $perPage);
        $stats = ExcelLog::getStats();

        view('reports/index', compact('logs', 'stats', 'pagination'));
    }

    public function delete()
    {
        Auth::requireRole(['admin']);

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'Thiếu ID log!';
            redirect('/excel-logs');
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("DELETE FROM excel_logs WHERE id = ?");
        $stmt->execute([$id]);

        $_SESSION['success'] = 'Đã xóa log thành công!';
        redirect('/excel-logs');
    }

    public function clearAll()
    {
        Auth::requireRole(['admin']);

        $db = Database::getInstance()->getConnection();
        $db->exec("TRUNCATE TABLE excel_logs");

        $_SESSION['success'] = 'Đã xóa toàn bộ lịch sử!';
        redirect('/excel-logs');
    }
}
