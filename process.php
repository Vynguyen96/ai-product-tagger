<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php'; // Kết nối tới MySQL

// API Key của bạn
define('GEMINI_API_KEY', 'YOUR_GEMINI_API_KEY_HERE');

if (GEMINI_API_KEY === 'YOUR_GEMINI_API_KEY_HERE' || empty(GEMINI_API_KEY)) {
    http_response_code(500);
    echo json_encode(['error' => 'Bạn chưa điền GEMINI_API_KEY trong file process.php!']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['product_image'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Vui lòng tải lên một hình ảnh.']);
    exit;
}

$file = $_FILES['product_image'];

// 1. Kiểm tra lỗi upload và định dạng file
if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'Lỗi trong quá trình tải file lên. Mã lỗi PHP: ' . $file['error']]);
    exit;
}

$allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mimeType, $allowedMimeTypes)) {
    http_response_code(400);
    echo json_encode(['error' => 'Chỉ chấp nhận định dạng JPG, PNG hoặc WEBP.']);
    exit;
}

// 2. Lưu file vào thư mục uploads/
$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$fileName = uniqid('prod_', true) . '.' . $extension;
$destination = $uploadDir . $fileName;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    http_response_code(500);
    echo json_encode(['error' => 'Không thể lưu file vào thư mục uploads/.']);
    exit;
}

// 3. Chuyển đổi ảnh sang Base64 để gửi qua API
$imageData = base64_encode(file_get_contents($destination));

// 4. Chuẩn bị Payload gọi Gemini 3.5 Flash-lite API
$apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key=' . GEMINI_API_KEY;

$prompt = "Bạn là chuyên gia thương mại điện tử và SEO. Hãy phân tích hình ảnh sản phẩm này và thực hiện các yêu cầu sau bằng tiếng Việt có dấu đầy đủ:\n"
        . "1. Tạo thẻ Alt Text ngắn gọn, chuẩn SEO, viết bằng tiếng Việt có dấu đầy đủ (tuyệt đối không viết không dấu) mô tả chính xác sản phẩm.\n"
        . "2. Viết đoạn mô tả sản phẩm hấp dẫn (khoảng 2-3 câu) nêu bật đặc điểm, màu sắc, chất liệu hoặc công dụng nhìn thấy được.\n"
        . "3. Gắn từ 5 đến 8 thẻ từ khóa (tags) liên quan đến danh mục, màu sắc, phong cách của sản phẩm.\n"
        . "4. Thực hiện OCR: Trích xuất toàn bộ chữ, thông số kỹ thuật, tên thương hiệu in trên bao bì hoặc sản phẩm (nếu không có chữ nào thì để trống).";

$payload = [
    'contents' => [
        [
            'parts' => [
                ['text' => $prompt],
                [
                    'inline_data' => [
                        'mime_type' => $mimeType,
                        'data' => $imageData
                    ]
                ]
            ]
        ]
    ],
    'generationConfig' => [
        'temperature' => 0.2,
        'responseMimeType' => 'application/json',
        'responseSchema' => [
            'type' => 'OBJECT',
            'properties' => [
                'alt_text' => [
                    'type' => 'STRING',
                    'description' => 'Mô tả ngắn chuẩn SEO bằng tiếng Việt có dấu đầy đủ cho thuộc tính alt của thẻ img'
                ],
                'description' => [
                    'type' => 'STRING',
                    'description' => 'Đoạn văn mô tả chi tiết sản phẩm phục vụ bán hàng'
                ],
                'tags' => [
                    'type' => 'ARRAY',
                    'items' => ['type' => 'STRING'],
                    'description' => 'Danh sách các từ khóa phân loại sản phẩm'
                ],
                'ocr_text' => [
                    'type' => 'STRING',
                    'description' => 'Toàn bộ văn bản trích xuất được từ hình ảnh'
                ]
            ],
            'required' => ['alt_text', 'description', 'tags', 'ocr_text']
        ]
    ]
];

// 5. Gửi HTTP Request bằng cURL (Đã cấu hình tương thích WampServer Localhost)
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

// Bỏ qua lỗi chứng chỉ SSL trên WAMP Localhost
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

// Xử lý và in rõ chi tiết lỗi nếu gọi API thất bại
if ($curlError || $httpCode !== 200) {
    http_response_code(500);
    $apiResponse = json_decode($response, true);
    $errorDetail = $curlError ?: ($apiResponse['error']['message'] ?? 'HTTP Code ' . $httpCode);
    
    echo json_encode([
        'error' => 'Lỗi kết nối AI API: ' . $errorDetail,
        'details' => $curlError ?: $apiResponse
    ]);
    exit;
}

// 6. Trích xuất kết quả JSON từ phản hồi của Gemini
$resultData = json_decode($response, true);
$aiJsonText = $resultData['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
$parsedAiData = json_decode($aiJsonText, true);

$imagePath = 'uploads/' . $fileName;

// 7. LƯU DỮ LIỆU VÀO MYSQL (phpMyAdmin) - Đoạn này bị thiếu ở file cũ của bạn
try {
    $stmt = $pdo->prepare("
        INSERT INTO products (image_path, alt_text, description, tags, ocr_text) 
        VALUES (:image_path, :alt_text, :description, :tags, :ocr_text)
    ");
    
    $stmt->execute([
        ':image_path'  => $imagePath,
        ':alt_text'    => $parsedAiData['alt_text'] ?? '',
        ':description' => $parsedAiData['description'] ?? '',
        ':tags'        => json_encode($parsedAiData['tags'] ?? [], JSON_UNESCAPED_UNICODE),
        ':ocr_text'    => $parsedAiData['ocr_text'] ?? ''
    ]);
    
    $insertedId = $pdo->lastInsertId();
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Lỗi lưu vào MySQL: ' . $e->getMessage()]);
    exit;
}

// Trả về cho Frontend
echo json_encode([
    'success' => true,
    'id' => $insertedId,
    'image_url' => $imagePath,
    'ai_data' => $parsedAiData
]);