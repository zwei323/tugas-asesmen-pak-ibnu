CREATE DATABASE IF NOT EXISTS pengaduan_sekolah;
USE pengaduan_sekolah;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('pelapor','petugas','admin') NOT NULL
);
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL
);
CREATE TABLE complaints (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomor_pengaduan VARCHAR(30) UNIQUE,
  user_id INT NOT NULL,
  category_id INT NOT NULL,
  judul VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL,
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (category_id) REFERENCES categories(id)
);
INSERT INTO users (nama,username,password,role) VALUES
('Admin Sekolah','admin','$2y$10$Fq7JFJzQxdUwl2XKfWs3WerqOfFCbbp6yTH0K7IA4QkgsSJ3ANAGy','admin'),
('Petugas Layanan','petugas','$2y$10$Fq7JFJzQxdUwl2XKfWs3WerqOfFCbbp6yTH0K7IA4QkgsSJ3ANAGy','petugas'),
('Siswa Contoh','pelapor','$2y$10$Fq7JFJzQxdUwl2XKfWs3WerqOfFCbbp6yTH0K7IA4QkgsSJ3ANAGy','pelapor');
INSERT INTO categories (nama_kategori) VALUES ('Sarana dan Prasarana'),('Kebersihan'),('Pembelajaran'),('Administrasi');
