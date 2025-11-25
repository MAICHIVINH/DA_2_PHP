<?php
// app/models/Device.php

namespace App\Models;

use App\Core\Database;
use Exception;

class Device
{
    public static function all()
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT d.*, r.name as room_name, dt.name as type_name 
                FROM devices d 
                LEFT JOIN rooms r ON d.room_id = r.id 
                LEFT JOIN device_types dt ON d.device_type_id = dt.id 
                ORDER BY d.created_at DESC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll();
    }

    public static function create($data)
    {
        $db = Database::getInstance()->getConnection();

        $sql = "INSERT INTO devices (
                    asset_tag, serial_number, model, device_type_id, room_id, 
                    assigned_slot, device_status, purchase_date, warranty_end, 
                    notes, photo_url, cloudinary_id
                ) VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                )";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            $data['asset_tag'] ?? null,
            $data['serial_number'] ?? null,
            $data['model'] ?? null,
            $data['device_type_id'] ?? null,
            $data['room_id'] ?? null,
            $data['assigned_slot'] ?? null,
            $data['device_status'] ?? 'active',
            $data['purchase_date'] ?? null,
            $data['warranty_end'] ?? null,
            $data['notes'] ?? null,
            $data['photo_url'] ?? null,
            $data['cloudinary_id'] ?? null
        ]);
    }

    public static function find($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
        SELECT d.*, 
               dt.name as type_name, 
               r.name as room_name 
        FROM devices d
        LEFT JOIN device_types dt ON d.device_type_id = dt.id
        LEFT JOIN rooms r ON d.room_id = r.id
        WHERE d.id = ?
    ");
        $stmt->execute([$id]);
        $device = $stmt->fetch();

        if (!$device) return null;

        // Xử lý null
        $device['type_name'] = $device['type_name'] ?? 'Không xác định';
        $device['room_name'] = $device['room_name'] ?? 'Chưa gắn phòng';
        $device['assigned_slot'] = $device['assigned_slot'] ?? 'Chưa xác định';

        return $device;
    }

    public static function update($id, $data)
    {
        $db = Database::getInstance()->getConnection();

        // Lấy thiết bị cũ để biết ảnh cũ là gì
        $old = self::find($id);

        // Chuẩn bị các field sẽ update
        $fields = [
            'asset_tag'       => $data['asset_tag'] ?? null,
            'serial_number'   => $data['serial_number'] ?? null,
            'model'           => $data['model'] ?? null,
            'device_type_id'  => $data['device_type_id'] ?? null,
            'room_id'         => $data['room_id'] ?? null,
            'assigned_slot'   => $data['assigned_slot'] ?? null,
            'device_status'   => $data['device_status'] ?? 'active',
            'purchase_date'   => $data['purchase_date'] ?? null,
            'warranty_end'    => $data['warranty_end'] ?? null,
            'notes'           => $data['notes'] ?? null,
        ];

        // Chỉ cập nhật ảnh nếu có ảnh mới
        if (isset($data['photo_url']) && isset($data['cloudinary_id'])) {
            $fields['photo_url']     = $data['photo_url'];
            $fields['cloudinary_id'] = $data['cloudinary_id'];
        } else {
            // Giữ nguyên ảnh cũ
            $fields['photo_url']     = $old['photo_url'];
            $fields['cloudinary_id'] = $old['cloudinary_id'];
        }

        // Tạo câu SQL động
        $setParts = [];
        $values = [];
        foreach ($fields as $key => $value) {
            $setParts[] = "$key = ?";
            $values[] = $value;
        }
        $values[] = $id;

        $sql = "UPDATE devices SET " . implode(', ', $setParts) . " WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute($values);
    }

    public static function delete($id)
    {
        $db = Database::getInstance()->getConnection();

        try {
            $db->beginTransaction();

            // Đếm số replacement liên quan để thông báo cho người dùng
            $stmt = $db->prepare("
            SELECT COUNT(*) FROM replacements 
            WHERE old_device_id = ? OR new_device_id = ?
        ");
            $stmt->execute([$id, $id]);
            $replacementCount = $stmt->fetchColumn();

            // Đếm incidents và maintenances để thông báo đầy đủ
            $stmt = $db->prepare("SELECT COUNT(*) FROM incidents WHERE device_id = ?");
            $stmt->execute([$id]);
            $incidentCount = $stmt->fetchColumn();

            $stmt = $db->prepare("SELECT COUNT(*) FROM maintenances WHERE device_id = ?");
            $stmt->execute([$id]);
            $maintenanceCount = $stmt->fetchColumn();

            // Xóa thiết bị → nhờ CASCADE nên replacement sẽ tự xóa theo
            $stmt = $db->prepare("DELETE FROM devices WHERE id = ?");
            $stmt->execute([$id]);

            $db->commit();

            // Thông báo đẹp đẽ
            $msg = "Xóa thiết bị thành công!";
            if ($replacementCount > 0) {
                $msg .= " Đã tự động xóa $replacementCount lịch sử thay thế.";
            }
            if ($incidentCount > 0) {
                $msg .= " Đã xóa $incidentCount báo lỗi liên quan.";
            }
            if ($maintenanceCount > 0) {
                $msg .= " Đã xóa $maintenanceCount lịch bảo trì.";
            }

            $_SESSION['success'] = $msg;
        } catch (Exception $e) {
            $db->rollBack();
            $_SESSION['error'] = "Lỗi khi xóa thiết bị: " . $e->getMessage();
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
        $sql = "SELECT COUNT(*) FROM devices d 
            LEFT JOIN rooms r ON d.room_id = r.id 
            LEFT JOIN device_types dt ON d.device_type_id = dt.id
            WHERE d.asset_tag LIKE ? OR d.model LIKE ? OR r.name LIKE ? OR dt.name LIKE ?";
        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like, $like, $like]);
        return $stmt->fetchColumn();
    }

    public static function paginate($search = '', $page = 1, $perPage = 12)
    {
        $db = Database::getInstance()->getConnection();
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT d.*, r.name as room_name, dt.name as type_name 
            FROM devices d 
            LEFT JOIN rooms r ON d.room_id = r.id 
            LEFT JOIN device_types dt ON d.device_type_id = dt.id
            WHERE d.asset_tag LIKE ? OR d.model LIKE ? OR r.name LIKE ? OR dt.name LIKE ?
            ORDER BY d.created_at DESC
            LIMIT ? OFFSET ?";
        $stmt = $db->prepare($sql);
        $like = "%$search%";
        $stmt->execute([$like, $like, $like, $like, $perPage, $offset]);
        return $stmt->fetchAll();
    }

    public static function getByRoom($roomId)
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT d.*, dt.name as type_name 
            FROM devices d 
            LEFT JOIN device_types dt ON d.device_type_id = dt.id
            WHERE d.room_id = ? AND d.device_status = 'active'
            ORDER BY d.assigned_slot ASC, d.asset_tag ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute([$roomId]);
        return $stmt->fetchAll();
    }

    // Lấy thiết bị trong kho (room_id = 6, status = active hoặc maintenance)
    public static function getWarehouseDevices()
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT d.*, dt.name as type_name 
            FROM devices d 
            LEFT JOIN device_types dt ON d.device_type_id = dt.id
            WHERE d.room_id = 6 AND d.device_status IN ('active', 'maintenance')
            ORDER BY d.asset_tag ASC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll();
    }
}
