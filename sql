-- Membuat Database
CREATE DATABASE personal_homepage;
USE personal_homepage;

-- 1. Tabel Tingkat Pendidikan (Berdasarkan Gambar 3)
CREATE TABLE IF NOT EXISTS tingkat (
    id INT PRIMARY KEY,
    nama_tingkat VARCHAR(50)
);

INSERT INTO tingkat (id, nama_tingkat) VALUES
(4, 'SD'),
(5, 'SMP'),
(6, 'SMA'),
(7, 'S1 Teknik Informatika'),
(9, 'Pesantren'),
(10, 'TK');

-- 2. Tabel Data Sekolah (Berdasarkan Gambar 2)
CREATE TABLE IF NOT EXISTS sekolah (
    id INT PRIMARY KEY,
    nama_sekolah VARCHAR(100),
    jenjang VARCHAR(50),
    tahun_lulus YEAR,
    foto VARCHAR(255)
);

-- 3. Tabel Pengalaman/Organisasi (Berdasarkan Gambar 1)
CREATE TABLE IF NOT EXISTS pengalaman (
    id INT PRIMARY KEY,
    judul VARCHAR(100),
    tipe TEXT,
    tahun VARCHAR(20),
    foto VARCHAR(255)
);

INSERT INTO pengalaman (id, judul, tipe, tahun, foto) VALUES
(3, 'anggota pramuka', 'saat mts', '2019', 'not'),
(4, 'marching band', 'penguna bass 4', '2024-2025', 'not');

-- 4. Tabel Manajemen User (Berdasarkan Gambar 4)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(100),
    nama_lengkap VARCHAR(100),
    jabatan VARCHAR(50),
    role VARCHAR(50),
    foto_profil VARCHAR(255)
);

INSERT INTO users (id, username, password, nama_lengkap, jabatan, role, foto_profil) VALUES
(1, 'Fahri', 'admin123', 'Fahri mulaydi', 'Pimpinan', 'admin', '1778172936_6122.jpeg'),
(2, 'bahlil', 'monyet123', 'Bahlil lahdalia', 'Manager', 'Manager', 'default.jpg'),
(3, 'agus', 'rahasia123', 'Agus 700', 'Wakil.Pimpinan', 'Wakil.Pimpinan', 'default.jpg'),
(4, 'supratman', 'rahasia123', 'Supratman S.', 'Sekretaris', 'Sekretaris', 'default.jpg'),
(5, 'yani', 'rahasia123', 'Ahmad Yani', 'IT Support', 'IT Support', 'default.jpg');