CREATE TABLE IF NOT EXISTS pesan (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(50)  NOT NULL,
    pesan       VARCHAR(500) NOT NULL,
    dibuat_pada TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO pesan (nama, pesan) VALUES
('Raden', 'Halo, ini pesan pertama di buku tamu.'),
('Emyr',  'Aplikasi berjalan dengan Docker Compose.');