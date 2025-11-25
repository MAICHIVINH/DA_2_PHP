<?php
// app/models/ExcelLog.php
namespace App\Models;

use App\Core\Database;

class ExcelLog
{
    public static function log($action, $entity, $filename, $user_id, $row_count = 0, $success = 0, $error = 0, $errors_text = '')
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO excel_logs (action, entity, filename, user_id, row_count, success_count, error_count, errors_text)
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$action, $entity, $filename, $user_id, $row_count, $success, $error, $errors_text]);
    }
}