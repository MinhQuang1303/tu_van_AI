

CREATE DATABASE IF NOT EXISTS chat_ai_yte CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;



USE chat_ai_yte;

CREATE TABLE IF NOT EXISTS benh_nhan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten VARCHAR(100),
    trieu_chung TEXT,
    chan_doan VARCHAR(255),
    goi_y TEXT,
    thoi_gian TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS lich_nhac (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_benh_nhan VARCHAR(100),
    noi_dung TEXT,
    thoi_gian_nhac DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);