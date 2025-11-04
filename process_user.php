<?php
require_once __DIR__ . '/includes/db.php';
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['ten'])) {
    $stmt = $pdo->prepare("INSERT INTO benh_nhan (ten, email, sdt) VALUES (?, ?, ?)");
    $stmt->execute([$data['ten'], $data['email'], $data['sdt']]);
    echo json_encode([
        "status" => "ok",
        "id" => $pdo->lastInsertId()
    ]);
} else {
    echo json_encode(["status" => "error"]);
}
?>
