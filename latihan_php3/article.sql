CREATE TABLE IF NOT EXISTS article (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    tanggal DATE NOT NULL,
    username VARCHAR(50) NOT NULL
);

INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES
('Mulai Belajar Bootstrap', 'Hari ini saya mencoba grid system untuk membuat tata letak website responsif.', 'profil.jpg', '2026-12-12', 'admin'),
('Kuliah Basis Data', 'Belajar membuat tabel dan menulis query SQL pertama.', 'profil.jpg', '2026-12-11', 'admin'),
('Kerja Kelompok', 'Rapat bersama tim untuk membagi tugas proyek.', 'profil.jpg', '2026-12-10', 'admin');
