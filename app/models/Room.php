<?php
// app/models/Room.php
namespace App\Models;

use App\Core\Database;

class Room
{
    public static function all()
    {
        return self::paginate('', 1, PHP_INT_MAX); // giữ cho tương thích cũ
    }

    public static function find($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Lấy tất cả phòng trừ kho
    public static function getAllExceptWarehouse()
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT * FROM rooms WHERE id != 6 ORDER BY name ASC";
        return $db->query($sql)->fetchAll();
    }

    public static function create($data)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO rooms (name, location, capacity, description) VALUES (?, ?, ?, ?)");
        $stmt->execute([$data['name'], $data['location'], $data['capacity'], $data['description']]);
    }

    public static function update($id, $data)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE rooms SET name = ?, location = ?, capacity = ?, description = ? WHERE id = ?");
        $stmt->execute([
            $data['name'],
            $data['location'],
            $data['capacity'],
            $data['description'],
            $id
        ]);
    }

    public static function delete($id)
    {
        $db = Database::getInstance()->getConnection();

        try {
            $db->beginTransaction();

            $stmt = $db->prepare("SELECT COUNT(*) FROM devices WHERE room_id = ?");
            $stmt->execute([$id]);
            $deviceCount = $stmt->fetchColumn();

            $stmt = $db->prepare("SELECT COUNT(*) FROM bookings WHERE room_id = ?");
            $stmt->execute([$id]);
            $bookingCount = $stmt->fetchColumn();

            $stmt = $db->prepare("DELETE FROM incidents WHERE device_id IN (SELECT id FROM devices WHERE room_id = ?)");
            $stmt->execute([$id]);
            $incidentCount = $stmt->rowCount();

            // 2. Xóa maintenances liên quan đến devices trong phòng
            $stmt = $db->prepare("DELETE FROM maintenances WHERE device_id IN (SELECT id FROM devices WHERE room_id = ?)");
            $stmt->execute([$id]);
            $maintenanceCount = $stmt->rowCount();

            // 3. Xóa replacements liên quan đến devices trong phòng
            $stmt = $db->prepare("DELETE FROM replacements WHERE old_device_id IN (SELECT id FROM devices WHERE room_id = ?) OR new_device_id IN (SELECT id FROM devices WHERE room_id = ?)");
            $stmt->execute([$id, $id]);
            $replacementCount = $stmt->rowCount();

            // 4. Xóa tất cả devices trong phòng
            $stmt = $db->prepare("DELETE FROM devices WHERE room_id = ?");
            $stmt->execute([$id]);

            // 5. Xóa tất cả bookings của phòng
            $stmt = $db->prepare("DELETE FROM bookings WHERE room_id = ?");
            $stmt->execute([$id]);

            // 6. Cuối cùng xóa phòng
            $stmt = $db->prepare("DELETE FROM rooms WHERE id = ?");
            $stmt->execute([$id]);

            $db->commit();

            // Tạo thông báo chi tiết
            $msg = "Xóa phòng thành công!";
            $_SESSION['success'] = $msg;
        } catch (\Exception $e) {
            $db->rollBack();
            $_SESSION['error'] = 'Lỗi khi xóa phòng: ' . $e->getMessage();
        }
    }
    // public static function count()
    // {
    //     $db = \App\Core\Database::getInstance()->getConnection();
    //     $stmt = $db->query("SELECT COUNT(*) FROM " . strtolower(class_basename(static::class)) . "s");
    //     return (int)$stmt->fetchColumn();
    // }
    public static function count($search = '')
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT COUNT(*) FROM rooms 
                WHERE name LIKE ? OR location LIKE ? OR description LIKE ?";
        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like, $like]);
        return (int)$stmt->fetchColumn();
    }

    public static function paginate($search = '', $page = 1, $perPage = 3)
    {
        $db = Database::getInstance()->getConnection();
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT * FROM rooms 
                WHERE name LIKE ? OR location LIKE ? OR description LIKE ?
                ORDER BY name ASC
                LIMIT ? OFFSET ?";

        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like, $like, $perPage, $offset]);
        return $stmt->fetchAll();
    }
}
