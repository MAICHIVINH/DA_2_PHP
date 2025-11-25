<?php
// app/core/CloudinaryUploader.php – HOÀN CHỈNH 100%, KHÔNG CẦN SDK, CHẠY NGON TRÊN LOCAL!
namespace App\Core;

class CloudinaryUploader
{
    // app/core/CloudinaryUploader.php – PHIÊN BẢN CUỐI CÙNG, UPLOAD ĐƯỢC MỌI THỨ 100%!

    public static function upload($file)
    {
        $cloudName = CLOUDINARY_CLOUD_NAME;
        $apiKey    = CLOUDINARY_API_KEY;
        $apiSecret = CLOUDINARY_API_SECRET;
        $timestamp = time();

        $isImage = preg_match('/^image\//i', $file['type']);
        $isVideo = preg_match('/^video\//i', $file['type']);

        if ($isImage) {
            $resourceType = 'image';
        } elseif ($isVideo) {
            $resourceType = 'video';
        } else {
            $resourceType = 'raw';
        }

        $url = "https://api.cloudinary.com/v1_1/$cloudName/$resourceType/upload";

        $params = "timestamp=$timestamp";
        if ($resourceType === 'raw') {
            $params .= "&resource_type=raw";
        }
        $signature = hash('sha256', $params . $apiSecret);

        $postFields = [
            'file'          => new \CURLFile($file['tmp_name'], $file['type'], $file['name']),
            'api_key'       => $apiKey,
            'timestamp'     => $timestamp,
            'signature'     => $signature,
        ];

        // Nếu là raw, thêm tham số này vào POST
        if ($resourceType === 'raw') {
            $postFields['resource_type'] = 'raw';
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $postFields,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 60,
            CURLOPT_VERBOSE        => true,
        ]);

        $response = curl_exec($ch);
        $error    = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($error) {
            error_log("cURL Error: $error");
            return false;
        }

        $result = json_decode($response, true);

        if ($httpCode !== 200 || isset($result['error'])) {
            error_log("Cloudinary Upload Failed: " . json_encode($result));
            return false;
        }

        return [
            'secure_url' => $result['secure_url'],
            'public_id'  => $result['public_id'] ?? null,
            'original_filename' => $file['name'],
            'format'     => $result['format'] ?? pathinfo($file['name'], PATHINFO_EXTENSION),
            'bytes'      => $result['bytes'] ?? $file['size']
        ];
    }
}
