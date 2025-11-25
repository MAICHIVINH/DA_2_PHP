<?php
// app/controllers/AttachmentController.php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\Attachment;

class AttachmentController
{
    public function upload()
    {
        Auth::requireRole(['admin', 'technician']);

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== 0) {
            $_SESSION['error'] = 'Vui lòng chọn file!';
            redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
        }

        $parent_type = $_POST['parent_type'] ?? null;
        $parent_id   = $_POST['parent_id'] ?? null;

        if (!$parent_type || !$parent_id) {
            $_SESSION['error'] = 'Thiếu thông tin đính kèm!';
            redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
        }

        $uploadResult = \App\Core\CloudinaryUploader::upload($_FILES['file']);

        if (!$uploadResult || empty($uploadResult['secure_url'])) {
            $_SESSION['error'] = 'Upload file thất bại!';
            redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
        }

        Attachment::create($parent_type, $parent_id, [
            'secure_url' => $uploadResult['secure_url'],
            'public_id' => $uploadResult['public_id'] ?? null,
            'original_filename' => $_FILES['file']['name'],
            'format' => $uploadResult['format'],
            'bytes' => $uploadResult['bytes']
        ], $_SESSION['user_id']);

        $_SESSION['success'] = 'Thêm file thành công!';
        redirect('/devices/show/' . $parent_id);
    }

    public function delete()
    {
        Auth::requireRole(['admin', 'technician']);

        $id = $_GET['id'] ?? null;
        $parent_id = $_GET['parent_id'] ?? null;

        if (!$id || !$parent_id) {
            $_SESSION['error'] = 'Thiếu thông tin file!';
            redirect('/devices');
        }

        // Lấy thông tin file để xóa trên Cloudinary
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT public_id FROM attachments WHERE id = ?");
        $stmt->execute([$id]);
        $file = $stmt->fetch();

        if ($file && $file['public_id']) {
            // XÓA TRÊN CLOUDINARY
            $cloudinary = new \Cloudinary\Cloudinary([
                'cloud' => [
                    'cloud_name' => CLOUDINARY_CLOUD_NAME,
                    'api_key'     => CLOUDINARY_API_KEY,
                    'api_secret'  => CLOUDINARY_API_SECRET,
                ]
            ]);
            $cloudinary->uploadApi()->destroy($file['public_id']);
        }

        // XÓA TRONG DB
        $stmt = $db->prepare("DELETE FROM attachments WHERE id = ?");
        $stmt->execute([$id]);

        $_SESSION['success'] = 'Đã xóa file thành công!';
        redirect('/devices/show/' . $parent_id);
    }
}
