CREATE DATABASE perpustakaan;
USE perpustakaan;

CREATE TABLE buku (
    isbn VARCHAR(20) PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun YEAR NOT NULL,
    stok INT NOT NULL DEFAULT 0
);
