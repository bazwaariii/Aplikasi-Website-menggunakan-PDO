<?php
include 'config.php';
session_start();

try {
    $id = (int)$_POST['id'];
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
    $stmt = $conn->prepare("UPDATE transaksi SET tanggal=?, keterangan=?, jenis=?, jumlah=? WHERE id=?");
    
    // Execute with parameters
    if ($stmt->execute([$tanggal, $keterangan, $jenis, $jumlah, $id])) {
        $_SESSION['message'] = 'Transaksi berhasil diperbarui';
        $_SESSION['message_type'] = 'success';
    } else {
        throw new Exception('Gagal memperbarui transaksi');
    }
} catch (Exception $e) {
    $_SESSION['message'] = $e->getMessage();
    $_SESSION['message_type'] = 'danger';
}

header("Location: index.php");
exit();
?>