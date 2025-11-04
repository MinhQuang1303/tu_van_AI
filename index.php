<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chat AI Chuẩn Đoán Bệnh</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="chat-container">

    <h2>🤖 AI Chuẩn Đoán Bệnh</h2>
    <a href="lich_su.php" style="font-size:14px; color:#2e89ff;">📜 Xem lịch sử chẩn đoán</a>

    <div id="patient-form">
        <p><b>Nhập tên của bạn để bắt đầu:</b></p>
        <input type="text" id="patient-name" placeholder="Nhập tên bệnh nhân...">
        <button onclick="startChat()">Bắt đầu</button>
    </div>
<div class="card mb-3 p-3">
  <h4>Thông tin bệnh nhân</h4>
  <form id="formUser">
    <div class="mb-2">
      <label>Tên</label>
      <input type="text" id="ten" class="form-control" required>
    </div>
    <div class="mb-2">
      <label>Email (tùy chọn)</label>
      <input type="email" id="email" class="form-control">
    </div>
    <div class="mb-2">
      <label>Số điện thoại (tùy chọn)</label>
      <input type="text" id="sdt" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Bắt đầu tư vấn</button>
  </form>
</div>

<script>
let benhNhanID = null;

document.getElementById("formUser").addEventListener("submit", async (e) => {
  e.preventDefault();
  const data = {
    ten: document.getElementById("ten").value,
    email: document.getElementById("email").value,
    sdt: document.getElementById("sdt").value
  };
  const res = await fetch("process_user.php", {
    method: "POST",
    headers: {"Content-Type": "application/json"},
    body: JSON.stringify(data)
  });
  const json = await res.json();
  if (json.status === "ok") {
    benhNhanID = json.id;
    alert("Chào " + data.ten + "! Bạn có thể bắt đầu mô tả triệu chứng.");
    document.getElementById("formUser").style.display = "none";
    document.getElementById("chat-box").style.display = "block";
  }
});
</script>

    <div id="chat-box" style="display:none;"></div>

    <div class="chat-input" style="display:none;">
        <input type="text" id="user-input" placeholder="Nhập triệu chứng của bạn...">
        <button onclick="sendMessage()">Gửi</button>
    </div>
</div>
<div id="lich-nhac" class="card mt-3 p-3">
  <h5>Lịch nhắc của bạn</h5>
  <div id="ds-nhac"></div>
</div>

<script>
async function loadNhac() {
  if (!benhNhanID) return;
  const res = await fetch("show_nhac.php?id=" + benhNhanID);
  const html = await res.text();
  document.getElementById("ds-nhac").innerHTML = html;
}
setInterval(loadNhac, 10000); // Tự động tải mỗi 10s
</script>

<script src="assets/script.js"></script>
</body>
</html>
