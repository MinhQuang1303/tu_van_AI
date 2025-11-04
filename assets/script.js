let patientName = "";

function startChat() {
    const name = document.getElementById('patient-name').value.trim();
    if (!name) {
        alert("Vui lòng nhập tên của bạn!");
        return;
    }

    patientName = name;

    // Ẩn form nhập tên
    document.getElementById('patient-form').style.display = 'none';
    document.getElementById('chat-box').style.display = 'block';
    document.querySelector('.chat-input').style.display = 'flex';

    const box = document.getElementById('chat-box');
    box.innerHTML = `<div class='bot-msg'>Xin chào <b>${patientName}</b> 👋! Hãy mô tả triệu chứng bạn đang gặp.</div>`;
}

function sendMessage() {
    const msg = document.getElementById('user-input').value.trim();
    if (!msg) return;

    const chatBox = document.getElementById('chat-box');
    chatBox.innerHTML += `<div class="user-msg"><b>${patientName}:</b> ${msg}</div>`;
    document.getElementById('user-input').value = '';

    fetch('process_chat.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'msg=' + encodeURIComponent(msg) + '&name=' + encodeURIComponent(patientName)
    })
    .then(res => res.text())
    .then(data => {
        chatBox.innerHTML += `<div class="bot-msg"><b>AI:</b> ${data}</div>`;
        chatBox.scrollTop = chatBox.scrollHeight;
    });
    function showReminderForm() {
    const chatBox = document.getElementById('chat-box');
    chatBox.innerHTML += `
        <div class="bot-msg">
            <b>AI:</b> Hãy nhập nội dung nhắc nhở của bạn:
            <input type="text" id="reminder-text" placeholder="VD: Uống thuốc sau ăn sáng">
            <input type="datetime-local" id="reminder-time">
            <button onclick="saveReminder()">Lưu lịch</button>
        </div>
    `;
    chatBox.scrollTop = chatBox.scrollHeight;
}

function saveReminder() {
    const text = document.getElementById('reminder-text').value.trim();
    const time = document.getElementById('reminder-time').value;

    if (!text || !time) {
        alert("Vui lòng nhập đủ nội dung và thời gian!");
        return;
    }

    fetch('save_reminder.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'name=' + encodeURIComponent(patientName) + '&text=' + encodeURIComponent(text) + '&time=' + encodeURIComponent(time)
    })
    .then(res => res.text())
    .then(data => {
        const chatBox = document.getElementById('chat-box');
        chatBox.innerHTML += `<div class='bot-msg'>💡 ${data}</div>`;
    });
}

}
