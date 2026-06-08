SET FOREIGN_KEY_CHECKS = 0;
DELETE FROM log_aktivitas;
DELETE FROM capaian;
DELETE FROM users;
DELETE FROM provinsi;

ALTER TABLE log_aktivitas AUTO_INCREMENT = 1;
ALTER TABLE capaian AUTO_INCREMENT = 1;
ALTER TABLE users AUTO_INCREMENT = 1;
ALTER TABLE provinsi AUTO_INCREMENT = 1;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO users (nama, username, password, role) VALUES
('Administrator', 'admin', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgCfl7p92ldGxad68LJZdL17lhWy', 'admin'),
('Pegawai Satu', 'pegawai', '$2y$10$vI8pDlNpT9rF3p8GjK4GuekI.vK1q0q2yM1q0q2yM1q0q2yM1q0q2', 'pegawai');

INSERT INTO provinsi (nama_provinsi) VALUES
('Aceh'), ('Sumatera Utara'), ('Sumatera Barat'), ('Riau'), ('Kepulauan Riau'),
('Jambi'), ('Bengkulu'), ('Sumatera Selatan'), ('Kepulauan Bangka Belitung'), ('Lampung'),
('DKI Jakarta'), ('Banten'), ('Jawa Barat'), ('Jawa Tengah'), ('DI Yogyakarta'), ('Jawa Timur'),
('Bali'), ('Nusa Tenggara Barat'), ('Nusa Tenggara Timur'),
('Kalimantan Barat'), ('Kalimantan Tengah'), ('Kalimantan Selatan'), ('Kalimantan Timur'), ('Kalimantan Utara'),
('Sulawesi Utara'), ('Gorontalo'), ('Sulawesi Tengah'), ('Sulawesi Barat'), ('Sulawesi Selatan'), ('Sulawesi Tenggara'),
('Maluku'), ('Maluku Utara'), ('Papua Barat'), ('Papua');
