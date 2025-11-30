<?php
// app/models/Replacement.php
namespace App\Models;

use App\Core\Database;
use Exception;

class Replacement
{
    public static function all()
    {
        return self::paginate('', 1, PHP_INT_MAX);
    }

    public static function find($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT r.*, 
                               d1.asset_tag as old_asset_tag, 
                               d1.model as old_model,
                               d2.asset_tag as new_asset_tag,
                               d2.model as new_model,
                               u.full_name as replaced_by_name,
                               room.name as room_name
                        FROM replacements r
                        LEFT JOIN devices d1 ON r.old_device_id = d1.id
                        LEFT JOIN devices d2 ON r.new_device_id = d2.id
                        LEFT JOIN users u ON r.replaced_by = u.id
                        LEFT JOIN rooms room ON r.room_id = room.id
                        WHERE r.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function count($search = '')
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT COUNT(*) FROM replacements r
                LEFT JOIN devices d1 ON r.old_device_id = d1.id
                LEFT JOIN devices d2 ON r.new_device_id = d2.id
                LEFT JOIN users u ON r.replaced_by = u.id
                LEFT JOIN rooms room ON r.room_id = room.id
                WHERE d1.asset_tag LIKE ? 
                   OR d2.asset_tag LIKE ? 
                   OR r.reason LIKE ? 
                   OR u.full_name LIKE ?
                   OR room.name LIKE ?";
        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like, $like, $like, $like]);
        return (int)$stmt->fetchColumn();
    }

    // ✅ THÊM METHOD PAGINATE
    public static function paginate($search = '', $page = 1, $perPage = 3)
    {
        $db = Database::getInstance()->getConnection();
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT r.*, 
                       d1.asset_tag as old_asset_tag, 
                       d1.model as old_model,
                       d2.asset_tag as new_asset_tag,
                       d2.model as new_model,
                       u.full_name as replaced_by_name,
                       room.name as room_name
                FROM replacements r
                LEFT JOIN devices d1 ON r.old_device_id = d1.id
                LEFT JOIN devices d2 ON r.new_device_id = d2.id
                LEFT JOIN users u ON r.replaced_by = u.id
                LEFT JOIN rooms room ON r.room_id = room.id
                WHERE d1.asset_tag LIKE ? 
                   OR d2.asset_tag LIKE ? 
                   OR r.reason LIKE ? 
                   OR u.full_name LIKE ?
                   OR room.name LIKE ?
                ORDER BY r.replaced_at DESC
                LIMIT ? OFFSET ?";

        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like, $like, $like, $like, $perPage, $offset]);
        return $stmt->fetchAll();
    }

    public static function create($data)
    {
        $db = Database::getInstance()->getConnection();

        // Lấy thông tin thiết bị cũ
        $stmt = $db->prepare("SELECT room_id, assigned_slot FROM devices WHERE id = ?");
        $stmt->execute([$data['old_device_id']]);
        $old = $stmt->fetch();

        if (!$old) {
            $_SESSION['error'] = 'Không tìm thấy thiết bị cũ!';
            return;
        }

        // Kiểm tra thiết bị mới có nằm trong kho không
        $stmt = $db->prepare("SELECT room_id, device_status FROM devices WHERE id = ?");
        $stmt->execute([$data['new_device_id']]);
        $new = $stmt->fetch();

        if (!$new) {
            $_SESSION['error'] = 'Không tìm thấy thiết bị mới!';
            return;
        }

        if ($new['room_id'] != 6) {
            $_SESSION['error'] = 'Thiết bị mới phải nằm trong kho!';
            return;
        }

        $db->beginTransaction();
        try {
            // 1. Ghi lịch sử thay thế
            $sql = "INSERT INTO replacements (old_device_id, new_device_id, replaced_by, reason, notes, replaced_at, room_id)
                    VALUES (?, ?, ?, ?, ?, CURDATE(), ?)";
            $db->prepare($sql)->execute([
                $data['old_device_id'],
                $data['new_device_id'],
                $_SESSION['user_id'],
                $data['reason'],
                $data['notes'] ?? null,
                $data['room_id']
            ]);

            // 2. Thiết bị cũ → về Kho + trạng thái maintenance
            $db->prepare("UPDATE devices SET 
                         room_id = 6, 
                         assigned_slot = NULL, 
                         device_status = 'maintenance' 
                         WHERE id = ?")
                ->execute([$data['old_device_id']]);

            // 3. Thiết bị mới → gắn vào phòng + vị trí của thiết bị cũ
            $db->prepare("UPDATE devices SET 
                         room_id = ?, 
                         assigned_slot = ?, 
                         device_status = 'active' 
                         WHERE id = ?")
                ->execute([
                    $old['room_id'],
                    $old['assigned_slot'],
                    $data['new_device_id']
                ]);

            $db->commit();
            $_SESSION['success'] = 'Thay thế thành công! Thiết bị mới đã được lắp đặt, thiết bị cũ đã về kho (bảo trì).';
        } catch (Exception $e) {
            $db->rollBack();
            $_SESSION['error'] = 'Lỗi: ' . $e->getMessage();
        }
    }

    public static function delete($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("DELETE FROM replacements WHERE id = ?");
        $stmt->execute([$id]);
    }
}
