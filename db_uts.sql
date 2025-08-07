CREATE DATABASE crud_uts;

USE crud_uts;

CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    keterangan VARCHAR(255) NOT NULL,
    jenis ENUM('Pemasukan', 'Pengeluaran') NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL
);
