<?php
/**
 * 🔐 Cấu hình OpenAI an toàn cho TU_VAN_AI
 * Tự động load key từ .env hoặc config.local.php
 */

// Nếu có file config.local.php (ưu tiên)
if (file_exists(__DIR__ . '/config.local.php')) {
    include __DIR__ . '/config.local.php';
} else {
    // Đọc file .env
    $envPath = __DIR__ . '/../.env';
    if (file_exists($envPath)) {
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) continue;
            list($key, $value) = explode('=', $line, 2);
            putenv(trim($key) . '=' . trim($value));
        }
    }

    $api_key = getenv('OPENAI_API_KEY');
}

// Báo lỗi nếu không có key
if (empty($api_key)) {
    die("⚠️ Không tìm thấy OpenAI API Key. Vui lòng thêm vào .env hoặc includes/config.local.php");
}
?>
