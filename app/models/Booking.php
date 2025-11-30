<?php
// app/models/Booking.php

namespace App\Models;

use App\Core\Database;

class Booking
{
    public static function all()
    {
        return self::paginateForCurrentUser('', 1, PHP_INT_MAX);
    }

    public static function allForCurrentUser()
    {
        return self::paginateForCurrentUser('', 1, PHP_INT_MAX);
    }

    public static function countForCurrentUser($search = '')
    {
        $db = Database::getInstance()->getConnection();

        if (in_array($_SESSION['role'] ?? '', ['admin'])) {
            // Admin thấy tất cả
            $sql = "SELECT COUNT(*) FROM bookings b
                    LEFT JOIN rooms r ON b.room_id = r.id
                    LEFT JOIN users u ON b.user_id = u.id
                    WHERE r.name LIKE ? 
                       OR u.full_name LIKE ? 
                       OR b.purpose LIKE ?";
            $stmt = $db->prepare($sql);
            $like = "%$search%";
            $stmt->execute([$like, $like, $like]);
        } else {
            // User khác chỉ thấy của mình
            $sql = "SELECT COUNT(*) FROM bookings b
                    LEFT JOIN rooms r ON b.room_id = r.id
                    LEFT JOIN users u ON b.user_id = u.id
                    WHERE b.user_id = ?
                      AND (r.name LIKE ? 
                       OR u.full_name LIKE ? 
                       OR b.purpose LIKE ?)";
            $stmt = $db->prepare($sql);
            $like = "%$search%";
            $stmt->execute([$_SESSION['user_id'], $like, $like, $like]);
        }

        return (int)$stmt->fetchColumn();
    }

    // ✅ THÊM METHOD PAGINATE
    public static function paginateForCurrentUser($search = '', $page = 1, $perPage = 5)
    {
        $db = Database::getInstance()->getConnection();
        $offset = ($page - 1) * $perPage;

        if (in_array($_SESSION['role'] ?? '', ['admin'])) {
            // Admin thấy tất cả
            $sql = "SELECT b.*, r.name as room_name, u.full_name as user_name, u.role as user_role
                    FROM bookings b
                    LEFT JOIN rooms r ON b.room_id = r.id
                    LEFT JOIN users u ON b.user_id = u.id
                    WHERE r.name LIKE ? 
                       OR u.full_name LIKE ? 
                       OR b.purpose LIKE ?
                    ORDER BY b.start_time DESC
                    LIMIT ? OFFSET ?";
            $stmt = $db->prepare($sql);
            $like = "%$search%";
            $stmt->execute([$like, $like, $like, $perPage, $offset]);
        } else {
            // User khác chỉ thấy của mình
            $sql = "SELECT b.*, r.name as room_name, u.full_name as user_name, u.role as user_role
                    FROM bookings b
                    LEFT JOIN rooms r ON b.room_id = r.id
                    LEFT JOIN users u ON b.user_id = u.id
                    WHERE b.user_id = ?
                      AND (r.name LIKE ? 
                       OR u.full_name LIKE ? 
                       OR b.purpose LIKE ?)
                    ORDER BY b.start_time DESC
                    LIMIT ? OFFSET ?";
            $stmt = $db->prepare($sql);
            $like = "%$search%";
            $stmt->execute([$_SESSION['user_id'], $like, $like, $like, $perPage, $offset]);
        }

        return $stmt->fetchAll();
    }

    public static function find($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT b.*, r.name as room_name, u.full_name as user_name 
                              FROM bookings b 
                              LEFT JOIN rooms r ON b.room_id = r.id 
                              LEFT JOIN users u ON b.user_id = u.id 
                              WHERE b.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($data)
    {
        $db = Database::getInstance()->getConnection();
        $sql = "INSERT INTO bookings (room_id, user_id, start_time, end_time, purpose, status) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $data['room_id'],
            $data['user_id'] ?? $_SESSION['user_id'],
            $data['start_time'],
            $data['end_time'],
            $data['purpose'],
            $data['status'] ?? 'pending'
        ]);
        return $db->lastInsertId();
    }

    public static function update($id, $data)
    {
        $db = Database::getInstance()->getConnection();
        $sql = "UPDATE bookings SET room_id=?, start_time=?, end_time=?, purpose=?, status='pending' WHERE id=?";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $data['room_id'],
            $data['start_time'],
            $data['end_time'],
            $data['purpose'],
            $id
        ]);
    }

    public static function approve($id, $approver_id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE bookings SET status='approved', approver_id=? WHERE id=?");
        $stmt->execute([$approver_id, $id]);
    }

    public static function reject($id, $approver_id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE bookings SET status='rejected', approver_id=? WHERE id=?");
        $stmt->execute([$approver_id, $id]);
    }

    public static function cancel($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE bookings SET status='cancelled' WHERE id=?");
        $stmt->execute([$id]);
    }

    public static function delete($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
    }

    // Kiểm tra xung đột lịch
    public static function hasConflict($room_id, $start_time, $end_time, $exclude_id = null)
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT COUNT(*) FROM bookings 
                WHERE room_id = ? 
                  AND status IN ('approved', 'pending')
                  AND id != ?
                  AND (
                    (start_time < ? AND end_time > ?) OR
                    (start_time < ? AND end_time > ?) OR
                    (? < start_time AND ? > end_time)
                  )";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $room_id,
            $exclude_id ?? 0,
            $end_time,
            $start_time,
            $end_time,
            $start_time,
            $start_time,
            $end_time
        ]);
        return $stmt->fetchColumn() > 0;
    }

    public static function countAll()
    {
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT COUNT(*) FROM bookings");
        return (int)$stmt->fetchColumn();
    }

    public static function countByStatus($status)
    {
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM bookings WHERE status = ?");
        $stmt->execute([$status]);
        return (int)$stmt->fetchColumn();
    }

    public static function countByUser($user_id)
    {
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return (int)$stmt->fetchColumn();
    }

    public static function countByUserAndStatus($user_id, $status)
    {
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = ?");
        $stmt->execute([$user_id, $status]);
        return (int)$stmt->fetchColumn();
    }
}
