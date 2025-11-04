<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/logic_ai.php';

if (!empty($_POST['msg'])) {
    $msg = trim($_POST['msg']);
    $name = trim($_POST['name'] ?? 'Người dùng ẩn danh');

    $response = analyze_symptoms($msg);

    // Lưu vào database
    $stmt = $pdo->prepare("INSERT INTO benh_nhan (ten, trieu_chung, chan_doan, goi_y) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $msg, $response['benh'], $response['goi_y']]);

    echo "Có thể bạn mắc: <b>{$response['benh']}</b><br>";
    echo "Gợi ý: {$response['goi_y']}<br>";
    echo "<br><a href='create_reminder.php?ten=" . urlencode($name) . "&noi_dung=" . urlencode($response['goi_y']) . "'>💊 Tạo lịch nhắc</a>";
}
?>
