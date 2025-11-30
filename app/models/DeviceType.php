<?php
// app/models/DeviceType.php
namespace App\Models;

use App\Core\Database;
use Exception;

class DeviceType
{
    public static function all()
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT dt.*, 
                COUNT(DISTINCT d.id) as device_count
                FROM device_types dt
                LEFT JOIN devices d ON dt.id = d.device_type_id
                GROUP BY dt.id
                ORDER BY dt.name";
        return $db->query($sql)->fetchAll();
    }

    public static function count($search = '')
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT COUNT(*) FROM device_types 
                WHERE name LIKE ? OR description LIKE ?";
        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like]);
        return (int)$stmt->fetchColumn();
    }

    public static function paginate($search = '', $page = 1, $perPage = 10)
    {
        $db = Database::getInstance()->getConnection();
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT dt.*, 
                COUNT(DISTINCT d.id) as device_count
                FROM device_types dt
                LEFT JOIN devices d ON dt.id = d.device_type_id
                WHERE dt.name LIKE ? OR dt.description LIKE ?
                GROUP BY dt.id
                ORDER BY dt.name ASC
                LIMIT ? OFFSET ?";
        
        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like, $perPage, $offset]);
        return $stmt->fetchAll();
    }

    public static function find($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM device_types WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($data)
    {
        $db = Database::getInstance()->getConnection();
        $sql = "INSERT INTO device_types (name, description) VALUES (?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $data['name'],
            $data['description'] ?? null
        ]);
        return $db->lastInsertId();
    }

    public static function update($id, $data)
    {
        $db = Database::getInstance()->getConnection();
        $sql = "UPDATE device_types SET name = ?, description = ? WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $data['name'],
            $data['description'] ?? null,
            $id
        ]);
    }

    public static function existsByName($name, $excludeId = null)
    {
        $db = Database::getInstance()->getConnection();

        if ($excludeId) {
            $stmt = $db->prepare("SELECT COUNT(*) FROM device_types WHERE name = ? AND id != ?");
            $stmt->execute([$name, $excludeId]);
        } else {
            $stmt = $db->prepare("SELECT COUNT(*) FROM device_types WHERE name = ?");
            $stmt->execute([$name]);
        }

        return $stmt->fetchColumn() > 0;
    }

    public static function getRelatedData($typeId)
    {
        $db = Database::getInstance()->getConnection();

        // Đếm số thiết bị
        $stmt = $db->prepare("SELECT COUNT(*) FROM devices WHERE device_type_id = ?");
        $stmt->execute([$typeId]);
        $deviceCount = $stmt->fetchColumn();
    }

    public static function delete($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("DELETE FROM device_types WHERE id = ?");
        $stmt->execute([$id]);
    }
}
