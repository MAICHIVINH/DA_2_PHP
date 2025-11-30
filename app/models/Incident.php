<?php
// app/models/Incident.php
namespace App\Models;

use App\Core\Database;

class Incident
{
    public static function all()
    {
        return self::paginate('', 1, PHP_INT_MAX);
    }

    public static function create($data)
    {
        $db = Database::getInstance()->getConnection();
        $sql = "INSERT INTO incidents (device_id, reporter_id, title, description, severity) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $data['device_id'],
            $_SESSION['user_id'],
            $data['title'],
            $data['description'],
            $data['severity'] ?? 'medium'
        ]);
    }

    public static function findById($id)
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT i.*, 
                       d.asset_tag, d.model, d.assigned_slot,
                       r.name as room_name,
                       u1.full_name as reporter_name, u1.email as reporter_email,
                       u2.full_name as technician_name, u2.email as technician_email
                FROM incidents i
                LEFT JOIN devices d ON i.device_id = d.id
                LEFT JOIN rooms r ON d.room_id = r.id
                LEFT JOIN users u1 ON i.reporter_id = u1.id
                LEFT JOIN users u2 ON i.technician_id = u2.id
                WHERE i.id = ?";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function assign($id, $technician_id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE incidents SET technician_id=?, status='in_progress' WHERE id=?");
        $stmt->execute([$technician_id, $id]);
    }

    public static function resolve($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE incidents SET status='resolved', resolved_at=NOW() WHERE id=?");
        $stmt->execute([$id]);
    }

    public static function delete($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("DELETE FROM incidents WHERE id = ?");
        $stmt->execute([$id]);
    }

    public static function count($search = '')
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT COUNT(*) FROM incidents i
                LEFT JOIN devices d ON i.device_id = d.id
                LEFT JOIN users u1 ON i.reporter_id = u1.id
                LEFT JOIN users u2 ON i.technician_id = u2.id
                WHERE i.title LIKE ? 
                   OR d.asset_tag LIKE ? 
                   OR u1.full_name LIKE ? 
                   OR u2.full_name LIKE ?";
        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like, $like, $like]);
        return (int)$stmt->fetchColumn();
    }

    public static function paginate($search = '', $page = 1, $perPage = 3)
    {
        $db = Database::getInstance()->getConnection();
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT i.*, d.asset_tag, 
                       u1.full_name as reporter_name, 
                       u2.full_name as technician_name
                FROM incidents i
                LEFT JOIN devices d ON i.device_id = d.id
                LEFT JOIN users u1 ON i.reporter_id = u1.id
                LEFT JOIN users u2 ON i.technician_id = u2.id
                WHERE i.title LIKE ? 
                   OR d.asset_tag LIKE ? 
                   OR u1.full_name LIKE ? 
                   OR u2.full_name LIKE ?
                ORDER BY i.created_at DESC
                LIMIT ? OFFSET ?";

        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like, $like, $like, $perPage, $offset]);
        return $stmt->fetchAll();
    }

    public static function countAll()
    {
        $db = \App\Core\Database::getInstance()->getConnection();
        return (int)$db->query("SELECT COUNT(*) FROM incidents")->fetchColumn();
    }

    public static function countByStatus($status)
    {
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM incidents WHERE status = ?");
        $stmt->execute([$status]);
        return (int)$stmt->fetchColumn();
    }

    public static function countByTechnician($technician_id)
    {
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM incidents WHERE technician_id = ?");
        $stmt->execute([$technician_id]);
        return (int)$stmt->fetchColumn();
    }

    public static function countResolvedByTechnician($technician_id)
    {
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM incidents WHERE technician_id = ? AND status = 'resolved'");
        $stmt->execute([$technician_id]);
        return (int)$stmt->fetchColumn();
    }
}
