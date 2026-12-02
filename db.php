<?php
$host = 'localhost';
$dbname = 'ai_product_tagger';
$username = 'root';
$password = ''; // Mặc định WAMP để trống mật khẩu

try {
    // 1. Kết nối tới MySQL server trước
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // 2. Tự động tạo database nếu chưa có và chọn sử dụng nó
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    // 3. Tự động tạo bảng products bên trong ai_product_tagger nếu chưa tồn tại
    $sql = "CREATE TABLE IF NOT EXISTS `products` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `image_path` varchar(255) NOT NULL COMMENT 'Đường dẫn file ảnh trong thư mục uploads',
      `alt_text` varchar(255) DEFAULT NULL COMMENT 'Thẻ Alt Text chuẩn SEO',
      `description` text DEFAULT NULL COMMENT 'Mô tả chi tiết sản phẩm',
      `tags` json DEFAULT NULL COMMENT 'Danh sách từ khóa dạng mảng JSON',
      `ocr_text` text DEFAULT NULL COMMENT 'Văn bản trích xuất từ ảnh (OCR)',
      `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    
    $pdo->exec($sql);

} catch (PDOException $e) {
    http_response_code(500);
    die(json_encode(['error' => 'Lỗi kết nối hoặc khởi tạo MySQL: ' . $e->getMessage()]));
}