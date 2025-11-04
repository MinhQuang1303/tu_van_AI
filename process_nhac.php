<?php
require_once __DIR__ . '/includes/db.php';
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['benh_nhan_id']) && !empty($data['noi_dung']) && !empty($data['thoi_gian'])) {
    $stmt = $pdo->prepare("INSERT INTO lich_nhac (benh_nhan_id, noi_dung, thoi_gian_nhac) VALUES (?, ?, ?)");
    $stmt->execute([$data['benh_nhan_id'], $data['noi_dung'], $data['thoi_gian']]);
    echo json_encode(["status" => "ok"]);
} else {
    echo json_encode(["status" => "error"]);
}
?>
