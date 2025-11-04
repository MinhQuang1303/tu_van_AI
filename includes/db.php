<?php
$host = "localhost";
$port = "3307";        // 👈 thêm dòng này
$user = "root";        // mặc định của Laragon
$pass = "";            // thường để trống
$db   = "chat_ai_yte";

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Kết nối thất bại: " . $e->getMessage());
}
?>
