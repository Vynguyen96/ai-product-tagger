<?php
require_once 'db.php';

// Lấy toàn bộ sản phẩm từ MySQL, sắp xếp mới nhất lên đầu
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử Sản phẩm đã phân tích</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 1100px; margin: 30px auto; padding: 0 20px; background: #f8fafc; color: #1e293b; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; background: white; padding: 16px 24px; border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .header h2 { margin: 0; font-size: 20px; }
        .btn { background: #2563eb; color: white; text-decoration: none; padding: 10px 18px; border-radius: 6px; font-weight: 500; font-size: 14px; }
        .btn:hover { background: #1d4ed8; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { padding: 14px 16px; text-align: left; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        th { background: #f1f5f9; font-weight: 600; font-size: 14px; color: #475569; }
        .prod-img { width: 90px; height: 90px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1; }
        .tag { display: inline-block; background: #dbeafe; color: #1e40af; padding: 3px 9px; border-radius: 999px; font-size: 12px; margin: 0 4px 4px 0; font-weight: 500; }
        .ocr-box { background: #f8fafc; padding: 8px; border-radius: 6px; border: 1px solid #e2e8f0; font-family: monospace; font-size: 12px; max-width: 220px; white-space: pre-line; }
        .empty-state { text-align: center; padding: 40px; color: #64748b; }
    </style>
</head>
<body>

<div class="header">
    <h2>Kho Dữ Liệu Sản Phẩm (<?= count($products) ?> ảnh)</h2>
    <a href="index.php" class="btn">+ Tải ảnh mới</a>
</div>

<table>
    <thead>
        <tr>
            <th style="width: 50px;">ID</th>
            <th style="width: 100px;">Hình ảnh</th>
            <th>SEO Alt Text & Mô tả sản phẩm</th>
            <th style="width: 220px;">Thẻ tự động (Tags)</th>
            <th style="width: 220px;">Văn bản (OCR)</th>
            <th style="width: 130px;">Ngày tạo</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($products)): ?>
            <tr>
                <td colspan="6" class="empty-state">Chưa có sản phẩm nào được phân tích. Hãy bấm "+ Tải ảnh mới" để bắt đầu!</td>
            </tr>
        <?php else: ?>
            <?php foreach ($products as $item): ?>
            <tr>
                <td><strong>#<?= $item['id'] ?></strong></td>
                <td>
                    <img class="prod-img" src="<?= htmlspecialchars($item['image_path']) ?>" alt="<?= htmlspecialchars($item['alt_text']) ?>">
                </td>
                <td style="font-size: 14px; line-height: 1.5;">
                    <div style="margin-bottom: 8px;">
                        <strong style="color: #0f172a;">Alt Text:</strong> 
                        <span style="color: #2563eb;"><?= htmlspecialchars($item['alt_text']) ?></span>
                    </div>
                    <div>
                        <strong style="color: #0f172a;">Mô tả:</strong> 
                        <?= htmlspecialchars($item['description']) ?>
                    </div>
                </td>
                <td>
                    <?php 
                    $tags = json_decode($item['tags'], true) ?: [];
                    foreach ($tags as $tag) {
                        echo '<span class="tag">#' . htmlspecialchars($tag) . '</span>';
                    }
                    ?>
                </td>
                <td>
                    <div class="ocr-box"><?= htmlspecialchars($item['ocr_text'] ?: '(Không có chữ)') ?></div>
                </td>
                <td style="font-size: 13px; color: #64748b;">
                    <?= date('d/m/Y H:i', strtotime($item['created_at'])) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>