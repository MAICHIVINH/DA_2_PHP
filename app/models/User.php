<?php
// app/models/User.php
namespace App\Models;

use App\Core\Database;

class User {
    public static function all()
    {
        return self::paginate('', 1, PHP_INT_MAX);
    }

    public static function count($search = '')
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT COUNT(*) FROM users WHERE 
                full_name LIKE ? OR 
                username LIKE ? OR 
                email LIKE ? OR 
                role LIKE ?";
        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like, $like, $like]);
        return (int)$stmt->fetchColumn();
    }

    public static function paginate($search = '', $page = 1, $perPage = 3)
    {
        $db = Database::getInstance()->getConnection();
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT * FROM users 
                WHERE full_name LIKE ? OR username LIKE ? OR email LIKE ? OR role LIKE ?
                ORDER BY created_at DESC
                LIMIT ? OFFSET ?";

        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like, $like, $like, $perPage, $offset]);
        return $stmt->fetchAll();
    }

    public static function find($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch(); // trả về mảng hoặc false
    }
}