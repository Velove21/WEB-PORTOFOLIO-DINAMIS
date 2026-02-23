CREATE DATABASE IF NOT EXISTS velo_portfolio;
USE velo_portfolio;

CREATE TABLE IF NOT EXISTS biodata (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE,
    umur INT,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan'),
    pendidikan_1 TEXT,
    pendidikan_2 TEXT,
    pendidikan_3 TEXT,
    hobi TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert a default record to be edited
INSERT INTO biodata (id, nama, tempat_lahir, tanggal_lahir, umur, jenis_kelamin, pendidikan_1, pendidikan_2, pendidikan_3, hobi)
SELECT 1, '', '', '2000-01-01', 0, 'Laki-laki', '', '', '', ''
WHERE NOT EXISTS (SELECT 1 FROM biodata WHERE id = 1);
