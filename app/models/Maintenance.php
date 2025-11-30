<?php
// app/models/Maintenance.php
namespace App\Models;

use App\Core\Database;

class Maintenance
{
    public static function all()
    {
        return self::paginate('', 1, PHP_INT_MAX);
    }

    public static function find($id)
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT m.*, d.asset_tag, d.model, u.full_name as technician_name
                FROM maintenances m
                LEFT JOIN devices d ON m.device_id = d.id
                LEFT JOIN users u ON m.technician_id = u.id
                WHERE m.id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function count($search = '')
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT COUNT(*) FROM maintenances m
                LEFT JOIN devices d ON m.device_id = d.id
                LEFT JOIN users u ON m.technician_id = u.id
                WHERE d.asset_tag LIKE ? 
                   OR d.model LIKE ? 
                   OR u.full_name LIKE ?
                   OR m.notes LIKE ?";
        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like, $like, $like]);
        return (int)$stmt->fetchColumn();
    }

    public static function paginate($search = '', $page = 1, $perPage = 5)
    {
        $db = Database::getInstance()->getConnection();
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT m.*, d.asset_tag, d.model, u.full_name as technician_name
                FROM maintenances m
                LEFT JOIN devices d ON m.device_id = d.id
                LEFT JOIN users u ON m.technician_id = u.id
                WHERE d.asset_tag LIKE ? 
                   OR d.model LIKE ? 
                   OR u.full_name LIKE ?
                   OR m.notes LIKE ?
                ORDER BY m.maintenance_date DESC
                LIMIT ? OFFSET ?";

        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like, $like, $like, $perPage, $offset]);
        return $stmt->fetchAll();
    }


    public static function create($data)
    {
        $db = Database::getInstance()->getConnection();
        $sql = "INSERT INTO maintenances (device_id, technician_id, maintenance_date, notes, cost, status)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $data['device_id'],
            $_SESSION['user_id'],
            $data['maintenance_date'],
            $data['notes'],
            $data['cost'] ?? 0,
            $data['status'] ?? 'planned'
        ]);
    }

    public static function update($id, $data)
    {
        $db = Database::getInstance()->getConnection();
        $sql = "UPDATE maintenances 
                SET device_id = ?, maintenance_date = ?, notes = ?, cost = ?
                WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $data['device_id'],
            $data['maintenance_date'],
            $data['notes'],
            $data['cost'],
            $id
        ]);
    }

    public static function delete($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("DELETE FROM maintenances WHERE id = ?");
        $stmt->execute([$id]);
    }

    public static function updateStatus($id, $status)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE maintenances SET status=? WHERE id=?");
        $stmt->execute([$status, $id]);
    }
}