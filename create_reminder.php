<?php
require_once __DIR__ . '/includes/reminder.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten = trim($_POST['ten'] ?? '');
    $noi_dung = trim($_POST['noi_dung'] ?? '');
    $thoi_gian = $_POST['thoi_gian'] ?? '';

    if ($ten && $noi_dung && $thoi_gian) {
        if (add_reminder($ten, $noi_dung, $thoi_gian)) {
            echo "✅ Đã tạo lịch nhắc thành công! <a href='view_reminders.php'>Xem danh sách</a>";
        } else {
            echo "❌ Lỗi khi thêm vào cơ sở dữ liệu.";
        }
    } else {
        echo "⚠️ Vui lòng nhập đầy đủ thông tin.";
    }
}
?>

<h3>🕐 Tạo lịch nhắc</h3>
<form method="POST">
    <label>Tên bệnh nhân:</label><br>
    <input type="text" name="ten" required><br><br>

    <label>Nội dung nhắc:</label><br>
    <textarea name="noi_dung" rows="3" cols="40" required></textarea><br><br>

    <label>Thời gian nhắc:</label><br>
    <input type="datetime-local" name="thoi_gian" required><br><br>

    <button type="submit">💊 Tạo lịch</button>
</form>

<p><a href="view_reminders.php">📅 Xem danh sách lịch nhắc</a></p>
