<?php
// app/models/ExcelLog.php
namespace App\Models;

use App\Core\Database;

class ExcelLog
{
    public static function log($action, $filename, $user_id, $row_count = 0, $success = 0, $error = 0, $errors_text = '')
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO excel_logs (action, filename, user_id, row_count, success_count, error_count, errors_text)
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$action, $filename, $user_id, $row_count, $success, $error, $errors_text]);
    }

    public static function all()
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("
            SELECT 
                el.*, 
                u.full_name,
                u.username
            FROM excel_logs el 
            LEFT JOIN users u ON el.user_id = u.id 
            ORDER BY el.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public static function getByUser($user_id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT * FROM excel_logs 
            WHERE user_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public static function count()
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT COUNT(*) FROM excel_logs");
        return (int)$stmt->fetchColumn();
    }

    public static function paginate($page = 1, $perPage = 10)
    {
        $db = Database::getInstance()->getConnection();
        $offset = ($page - 1) * $perPage;
        
        $stmt = $db->prepare("
            SELECT 
                el.*, 
                u.full_name,
                u.username
            FROM excel_logs el 
            LEFT JOIN users u ON el.user_id = u.id 
            ORDER BY el.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$perPage, $offset]);
        return $stmt->fetchAll();
    }

     public static function getStats()
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("
            SELECT 
                COUNT(*) as total_operations,
                SUM(CASE WHEN action = 'import' THEN 1 ELSE 0 END) as total_imports,
                SUM(CASE WHEN action = 'export' THEN 1 ELSE 0 END) as total_exports,
                SUM(row_count) as total_rows,
                SUM(success_count) as total_success,
                SUM(error_count) as total_errors
            FROM excel_logs
        ");
        return $stmt->fetch();
    }

    public static function cleanup($keep_last = 100)
    {
        $db = Database::getInstance()->getConnection();
        $db->exec("
            DELETE FROM excel_logs 
            WHERE id NOT IN (
                SELECT id FROM (
                    SELECT id FROM excel_logs 
                    ORDER BY created_at DESC 
                    LIMIT $keep_last
                ) tmp
            )
        ");
    }
}
