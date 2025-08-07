<?php 
include 'config.php'; 
$id = $_GET['id']; 

// PDO version - Get transaction by ID
$stmt = $conn->prepare("SELECT * FROM transaksi WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    // Handle case when transaction is not found
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaksi</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52,152,219,0.2);
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            text-align: center;
        }
        .btn:hover {
            background: #2980b9;
        }
        .btn-secondary {
            background: #95a5a6;
        }
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn-group .btn {
            flex: 1;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Transaksi</h2>
        <form id="editForm" action="update.php" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']); ?>">

            <div class="form-group">
                <label for="tanggal">Tanggal:</label>
                <input type="date" id="tanggal" name="tanggal" value="<?= htmlspecialchars($data['tanggal']); ?>" required>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan:</label>
                <input type="text" id="keterangan" name="keterangan" value="<?= htmlspecialchars($data['keterangan']); ?>" required>
            </div>

            <div class="form-group">
                <label for="jenis">Jenis:</label>
                <select id="jenis" name="jenis" required>
                    <option value="Pemasukan" <?= $data['jenis'] == 'Pemasukan' ? 'selected' : ''; ?>>Pemasukan</option>
                    <option value="Pengeluaran" <?= $data['jenis'] == 'Pengeluaran' ? 'selected' : ''; ?>>Pengeluaran</option>
                </select>
            </div>

            <div class="form-group">
                <label for="jumlah">Jumlah (Rp):</label>
                <input type="number" id="jumlah" name="jumlah" step="0.01" value="<?= htmlspecialchars($data['jumlah']); ?>" required>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('editForm').addEventListener('submit', function(e) {
            const jumlah = parseFloat(document.getElementById('jumlah').value);
            if (jumlah <= 0) {
                alert('Jumlah harus lebih besar dari 0');
                e.preventDefault();
            }
            
            const keterangan = document.getElementById('keterangan').value.trim();
            if (keterangan.length < 3) {
                alert('Keterangan harus minimal 3 karakter');
                e.preventDefault();
            }
        });
    </script>
</body>
</html>