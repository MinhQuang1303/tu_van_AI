<?php
require_once __DIR__ . '/db.php';

// 🟢 Thêm lịch nhắc
function add_reminder($ten, $noi_dung, $thoi_gian) {
    global $pdo;
    $sql = "INSERT INTO lich_nhac (ten_benh_nhan, noi_dung, thoi_gian_nhac) 
            VALUES (:ten, :noi_dung, :thoi_gian)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':ten' => $ten,
        ':noi_dung' => $noi_dung,
        ':thoi_gian' => $thoi_gian
    ]);
}

// 🟡 Lấy danh sách lịch nhắc
function get_reminders() {
    global $pdo;
    $sql = "SELECT * FROM lich_nhac ORDER BY thoi_gian_nhac DESC";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

// 🔴 Xóa lịch nhắc
function delete_reminder($id) {
    global $pdo;
    $sql = "DELETE FROM lich_nhac WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([':id' => $id]);
}

// ✏️ Cập nhật lịch nhắc
function update_reminder($id, $ten, $noi_dung, $thoi_gian) {
    global $pdo;
    $sql = "UPDATE lich_nhac 
            SET ten_benh_nhan = :ten, noi_dung = :noi_dung, thoi_gian_nhac = :thoi_gian 
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':ten' => $ten,
        ':noi_dung' => $noi_dung,
        ':thoi_gian' => $thoi_gian,
        ':id' => $id
    ]);
}
?>
