# AI Product Auto-Tagging & Vision OCR (PHP + MySQL)

Ứng dụng web tự động phân tích hình ảnh sản phẩm bằng trí tuệ nhân tạo (**Google Gemini Vision API**), hỗ trợ sinh thẻ **Alt Text** chuẩn SEO, viết **mô tả sản phẩm**, gắn **từ khóa phân loại (Auto-Tags)** và trích xuất văn bản trên bao bì (**OCR**).

## Tính năng chính
- **Upload & Bảo mật:** Kiểm tra định dạng MIME thực tế (`JPG`, `PNG`, `WEBP`) và lưu trữ ảnh an toàn trên server.
- **AI Vision & OCR:** Tích hợp mô hình `gemini-3.5-flash-lite` với cơ chế **Structured Outputs (JSON Schema)** đảm bảo dữ liệu trả về chuẩn cấu trúc.
- **Tự động hóa nội dung tiếng Việt:** Sinh Alt Text chuẩn SEO có dấu, đoạn mô tả bán hàng hấp dẫn, 5–8 thẻ tags và trích xuất thông số in trên sản phẩm.
- **Lưu trữ & Quản lý dữ liệu:** Tự động khởi tạo và lưu lịch sử phân tích vào cơ sở dữ liệu **MySQL** (thông qua PDO).

## Công nghệ sử dụng
- **Backend:** PHP 8.x (cURL, PDO)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, Vanilla JavaScript (Fetch API)
- **AI API:** Google Gemini API (`gemini-3.5-flash-lite`)

## Cấu trúc thư mục
```text
ai-product-tagger/
├── uploads/           # Thư mục lưu trữ hình ảnh sản phẩm tải lên
├── db.php             # Cấu hình kết nối MySQL & tự động khởi tạo bảng
├── index.php          # Giao diện tải ảnh và hiển thị kết quả phân tích AI
├── process.php        # Xử lý upload file, gọi Gemini API và lưu vào MySQL
├── history.php        # Trang xem danh sách sản phẩm đã phân tích
├── database.sql       # File SQL cấu trúc cơ sở dữ liệu
└── README.md          # Tài liệu hướng dẫn cài đặt