<?php
// app/models/Attachment.php
namespace App\Models;

use App\Core\Database;
use App\Core\Auth;

class Attachment
{
    public static function create($parent_type, $parent_id, $file_data, $uploaded_by)
    {
        $db = Database::getInstance()->getConnection();
        $sql = "INSERT INTO attachments 
            (parent_type, parent_id, url, public_id, filename, mime_type, size, uploaded_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $parent_type,
            $parent_id,
            $file_data['secure_url'],
            $file_data['public_id'] ?? null,
            $file_data['original_filename'],
            $file_data['format'],
            $file_data['bytes'],
            $uploaded_by
        ]);
    }

    public static function getByParent($parent_type, $parent_id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM attachments WHERE parent_type = ? AND parent_id = ? ORDER BY created_at DESC");
        $stmt->execute([$parent_type, $parent_id]);
        return $stmt->fetchAll();
    }
}
