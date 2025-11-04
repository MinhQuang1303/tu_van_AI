<?php
require_once __DIR__ . '/includes/reminder.php';

// Xử lý xóa
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    delete_reminder($id);
    header("Location: view_reminders.php");
    exit;
}

// Xử lý cập nhật
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
    $id = $_POST['update_id'];
    $ten = $_POST['ten'];
    $noi_dung = $_POST['noi_dung'];
    $thoi_gian = $_POST['thoi_gian'];
    update_reminder($id, $ten, $noi_dung, $thoi_gian);
    header("Location: view_reminders.php");
    exit;
}

$reminders = get_reminders();
?>

<h2>📅 Danh sách lịch nhắc</h2>
<a href="create_reminder.php">➕ Tạo lịch mới</a>
<br><br>

<table border="1" cellpadding="6" cellspacing="0">
    <tr style="background:#f3f3f3;">
        <th>ID</th>
        <th>Tên bệnh nhân</th>
        <th>Nội dung</th>
        <th>Thời gian nhắc</th>
        <th>Ngày tạo</th>
        <th>Hành động</th>
    </tr>

    <?php if (count($reminders) > 0): ?>
        <?php foreach ($reminders as $r): ?>
            <tr>
                <form method="POST">
                    <td><?= $r['id'] ?></td>
                    <td><input type="text" name="ten" value="<?= htmlspecialchars($r['ten_benh_nhan']) ?>" required></td>
                    <td><input type="text" name="noi_dung" value="<?= htmlspecialchars($r['noi_dung']) ?>" required></td>
                    <td><input type="datetime-local" name="thoi_gian" 
                        value="<?= date('Y-m-d\TH:i', strtotime($r['thoi_gian_nhac'])) ?>" required></td>
                    <td><?= htmlspecialchars($r['created_at']) ?></td>
                    <td>
                        <input type="hidden" name="update_id" value="<?= $r['id'] ?>">
                        <button type="submit">💾 Lưu</button>
                        <a href="?delete=<?= $r['id'] ?>" onclick="return confirm('Xóa lịch này?')">🗑️ Xóa</a>
                    </td>
                </form>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="6" align="center">Chưa có lịch nhắc nào.</td></tr>
    <?php endif; ?>
</table>
