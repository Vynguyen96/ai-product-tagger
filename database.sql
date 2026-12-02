-- Tạo cơ sở dữ liệu
CREATE DATABASE IF NOT EXISTS `ai_product_tagger` 
DEFAULT CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `ai_product_tagger`;

-- Tạo bảng lưu trữ thông tin ảnh sản phẩm và dữ liệu AI
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image_path` varchar(255) NOT NULL COMMENT 'Đường dẫn file ảnh trong thư mục uploads',
  `alt_text` varchar(255) DEFAULT NULL COMMENT 'Thẻ Alt Text chuẩn SEO',
  `description` text DEFAULT NULL COMMENT 'Mô tả chi tiết sản phẩm',
  `tags` json DEFAULT NULL COMMENT 'Danh sách từ khóa dạng mảng JSON',
  `ocr_text` text DEFAULT NULL COMMENT 'Văn bản trích xuất từ ảnh (OCR)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;