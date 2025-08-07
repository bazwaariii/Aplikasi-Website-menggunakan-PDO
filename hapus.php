<?php
include 'config.php';
session_start();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    try {
        // Check if transaction exists first
        $check = $conn->prepare("SELECT id FROM transaksi WHERE id = ?");
        $check->execute([$id]);
        
        if ($check->rowCount() > 0) {
            // Delete the transaction
            $stmt = $conn->prepare("DELETE FROM transaksi WHERE id = ?");
            $stmt->execute([$id]);
            
            $_SESSION['message'] = 'Transaksi berhasil dihapus';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Transaksi tidak ditemukan';
            $_SESSION['message_type'] = 'danger';
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = 'Error: ' . $e->getMessage();
        $_SESSION['message_type'] = 'danger';
    }
}

header("Location: index.php");
exit();
?>