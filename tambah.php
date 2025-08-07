<?php
include 'config.php';
session_start();

try {
    $tanggal = $_POST['tanggal'];
    $keterangan = trim($_POST['keterangan']);
    $jenis = $_POST['jenis'];
    $jumlah = (float)$_POST['jumlah'];

    // Basic validation
    if (empty($tanggal) || empty($keterangan) || empty($jenis) || $jumlah <= 0) {
        throw new Exception('Data tidak valid');
    }

    if (strlen($keterangan) < 3) {
        throw new Exception('Keterangan terlalu pendek');
    }

    // PDO prepared statement
    $stmt = $conn->prepare("INSERT INTO transaksi (tanggal, keterangan, jenis, jumlah) VALUES (?, ?, ?, ?)");
    
    // Execute with parameters
    if ($stmt->execute([$tanggal, $keterangan, $jenis, $jumlah])) {
        $_SESSION['message'] = 'Transaksi berhasil ditambahkan';
        $_SESSION['message_type'] = 'success';
    } else {
        throw new Exception('Gagal menambahkan transaksi');
    }
} catch (Exception $e) {
    $_SESSION['message'] = $e->getMessage();
    $_SESSION['message_type'] = 'danger';
}

header("Location: index.php");
exit();
?>