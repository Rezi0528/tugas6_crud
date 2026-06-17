CREATE DATABASE crud_rumahsakit;

USE crud_rumahsakit;

CREATE TABLE pasien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    umur INT,
    alamat TEXT,
    penyakit VARCHAR(100)
);