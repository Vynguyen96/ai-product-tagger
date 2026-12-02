<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Auto-Tagging & Vision OCR</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; background: #f8fafc; color: #1e293b; }
        .card { background: white; padding: 24px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .card-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 20px; }
        .card-header h2 { margin: 0; font-size: 20px; }
        .history-link { background: #f1f5f9; color: #2563eb; text-decoration: none; padding: 8px 14px; border-radius: 6px; font-size: 14px; font-weight: 600; border: 1px solid #cbd5e1; white-space: nowrap; transition: background 0.2s; }
        .history-link:hover { background: #e2e8f0; }
        .upload-box { border: 2px dashed #94a3b8; padding: 30px; text-align: center; border-radius: 8px; margin-bottom: 20px; background: #f1f5f9; }
        button { background: #2563eb; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-size: 16px; cursor: pointer; }
        button:disabled { background: #94a3b8; cursor: not-allowed; }
        .result-grid { display: none; grid-template-columns: 1fr 1.5fr; gap: 20px; margin-top: 24px; border-top: 1px solid #e2e8f0; padding-top: 24px; }
        .preview-img { width: 100%; border-radius: 8px; object-fit: cover; border: 1px solid #cbd5e1; }
        .tag { display: inline-block; background: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 999px; font-size: 13px; margin: 0 6px 6px 0; font-weight: 500; }
        .field-group { margin-bottom: 16px; }
        .field-label { font-weight: 600; font-size: 14px; color: #475569; margin-bottom: 4px; display: block; }
        .field-value { background: #f8fafc; padding: 10px; border-radius: 6px; border: 1px solid #e2e8f0; font-size: 15px; line-height: 1.5; }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h2>Tự động hóa gắn thẻ và Mô tả sản phẩm bằng AI Vision & OCR</h2>
        <a href="history.php" class="history-link">📂 Kho dữ liệu đã lưu</a>
    </div>

    <form id="uploadForm" class="upload-box">
        <input type="file" id="productImage" name="product_image" accept="image/jpeg, image/png, image/webp" required>
        <br><br>
        <button type="submit" id="submitBtn">Tải lên & Phân tích AI</button>
    </form>

    <div id="loading" style="display: none; text-align: center; color: #2563eb; font-weight: 500;">
        Đang tải ảnh và trích xuất dữ liệu bằng AI...
    </div>

    <div id="resultContainer" class="result-grid">
        <div>
            <img id="previewImg" class="preview-img" src="" alt="Preview">
        </div>
        <div>
            <div class="field-group">
                <span class="field-label">SEO Alt Text:</span>
                <div id="resAlt" class="field-value"></div>
            </div>
            <div class="field-group">
                <span class="field-label">Mô tả sản phẩm (Description):</span>
                <div id="resDesc" class="field-value"></div>
            </div>
            <div class="field-group">
                <span class="field-label">Thẻ tự động (Auto-Tags):</span>
                <div id="resTags" style="margin-top: 6px;"></div>
            </div>
            <div class="field-group">
                <span class="field-label">Văn bản trích xuất (OCR):</span>
                <div id="resOcr" class="field-value" style="white-space: pre-line; font-family: monospace;"></div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('uploadForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const fileInput = document.getElementById('productImage');
    if (!fileInput.files.length) return;

    const formData = new FormData();
    formData.append('product_image', fileInput.files[0]);

    const submitBtn = document.getElementById('submitBtn');
    const loading = document.getElementById('loading');
    const resultContainer = document.getElementById('resultContainer');

    submitBtn.disabled = true;
    loading.style.display = 'block';
    resultContainer.style.display = 'none';

    try {
        const response = await fetch('process.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();

        if (!response.ok || !data.success) {
            alert(data.error || 'Có lỗi xảy ra!');
            return;
        }

        // Hiển thị dữ liệu lên giao diện
        document.getElementById('previewImg').src = data.image_url;
        document.getElementById('resAlt').textContent = data.ai_data.alt_text;
        document.getElementById('resDesc').textContent = data.ai_data.description;
        document.getElementById('resOcr').textContent = data.ai_data.ocr_text || '(Không phát hiện văn bản trên ảnh)';

        const tagsContainer = document.getElementById('resTags');
        tagsContainer.innerHTML = '';
        data.ai_data.tags.forEach(tag => {
            const span = document.createElement('span');
            span.className = 'tag';
            span.textContent = '#' + tag;
            tagsContainer.appendChild(span);
        });

        resultContainer.style.display = 'grid';
    } catch (err) {
        alert('Lỗi kết nối mạng: ' + err.message);
    } finally {
        submitBtn.disabled = false;
        loading.style.display = 'none';
    }
});
</script>

</body>
</html>