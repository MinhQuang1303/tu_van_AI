<?php
require_once __DIR__ . '/includes/db.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>🩺 Lịch sử khám bệnh - Chat AI Y Tế</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f7f9fb;
            color: #222;
            margin: 0; padding: 0;
        }
        .container {
            width: 90%;
            max-width: 1000px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        h2 {
            color: #0078d7;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #eee;
            padding: 10px 12px;
            text-align: left;
        }
        th {
            background: #f0f6ff;
        }
        tr:hover {
            background: #f9fbff;
        }
        .btn {
            padding: 6px 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            background: #0078d7;
            color: white;
            transition: 0.2s;
        }
        .btn:hover {
            background: #005bb5;
        }
        .back {
            text-decoration: none;
            color: #0078d7;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🩺 Lịch sử chẩn đoán</h2>
    <a class="back" href="index.php">← Quay lại trang chính</a>
    <br><br>

    <?php
    $stmt = $pdo->query("SELECT * FROM benh_nhan ORDER BY thoi_gian DESC");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$rows) {
        echo "<p>Chưa có dữ liệu nào!</p>";
    } else {
        echo "<table>";
        echo "<tr><th>Tên bệnh nhân</th><th>Triệu chứng</th><th>Chẩn đoán</th><th>Gợi ý điều trị</th><th>Ngày khám</th><th>Hành động</th></tr>";

        foreach ($rows as $r) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($r['ten']) . "</td>";
            echo "<td>" . htmlspecialchars($r['trieu_chung']) . "</td>";
            echo "<td><b>" . htmlspecialchars($r['chan_doan']) . "</b></td>";
            echo "<td>" . htmlspecialchars($r['goi_y']) . "</td>";
            echo "<td>" . htmlspecialchars($r['thoi_gian']) . "</td>";
            echo "<td>
                    <button class='btn' onclick=\"taoLich('" . addslashes($r['ten']) . "', '" . addslashes($r['chan_doan']) . "')\">+ Nhắc lại</button>
                 </td>";
            echo "</tr>";
        }

        echo "</table>";
    }
    ?>
</div>

<script>
function taoLich(ten, benh) {
    const ngay = prompt("Nhập ngày giờ nhắc (YYYY-MM-DD HH:MM):");
    if (!ngay) return;
    const data = new FormData();
    data.append('ten', ten);
    data.append('noi_dung', 'Tái khám bệnh ' + benh);
    data.append('thoi_gian', ngay);

    fetch('create_reminder.php', {
        method: 'POST',
        body: data
    }).then(r => r.text()).then(console.log);
    alert("✅ Đã tạo lịch nhắc tái khám cho " + ten);
}
</script>

</body>
</html>
