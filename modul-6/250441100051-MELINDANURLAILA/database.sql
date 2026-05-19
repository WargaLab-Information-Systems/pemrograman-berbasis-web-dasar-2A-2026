CREATE DATABASE reservasi_hotel;

USE reservasi_hotel;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    username VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','user')
);

CREATE TABLE reservasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_tamu VARCHAR(100),
    tipe_kamar VARCHAR(100),
    checkin DATE,
    checkout DATE,
    jumlah_tamu INT,
    status_reservasi VARCHAR(50),
    metode_bayar VARCHAR(50),
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);