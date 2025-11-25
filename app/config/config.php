<?php
// app/config/config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'quan_ly_thiet_bi');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// QUAN TRỌNG: KHÔNG CÓ DẤU / CUỐI
define('BASE_URL', 'http://localhost/quan-ly-thiet-bi/public');

define('CLOUDINARY_CLOUD_NAME', 'dukqsdc4b');     // ← THAY ĐỔI
define('CLOUDINARY_API_KEY',    '214573957452952');     // ← THAY ĐỔI
define('CLOUDINARY_API_SECRET', 'jrd24kxZBuTd2ovucDeNHftyccY');

define('UPLOAD_MAX_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_MIMES', ['image/jpeg','image/png','application/pdf']);

define('SESSION_LIFETIME', 7200);