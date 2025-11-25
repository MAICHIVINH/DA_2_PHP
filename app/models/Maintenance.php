<?php
// app/models/Maintenance.php
namespace App\Models;

use App\Core\Database;

class Maintenance
{
    public static function all()
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT m.*, d.asset_tag, d.model, u.full_name as technician_name
                FROM maintenances m
                LEFT JOIN devices d ON m.device_id = d.id
                LEFT JOIN users u ON m.technician_id = u.id
                ORDER BY m.maintenance_date DESC";
        return $db->query($sql)->fetchAll();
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

    public static function updateStatus($id, $status)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE maintenances SET status=? WHERE id=?");
        $stmt->execute([$status, $id]);
    }
}