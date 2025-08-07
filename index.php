<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Keuangan Pribadi</title>
  <style>
    :root {
      --primary: rgb(8, 31, 100);
      --success: #2ecc71;
      --danger: #e74c3c;
      --warning: #f39c12;
      --dark: #2c3e50;
      --light: #ecf0f1;
      --gray: #95a5a6;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      padding: 20px;
      color: #333;
      line-height: 1.6;
    }
    .search-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 10px;
    width: 100%;
    flex-wrap: wrap;
    }

    .search-wrapper {
    position: relative;
    flex-grow: 1;
    min-width: 200px;
    }

    .search-input {
    width: 100%;
    padding: 8px 12px 8px 35px;
    border: 1px solid #ccc;
    border-radius: 10px;
    box-sizing: border-box;
    }

    .container {
      max-width: 1200px;
      margin: auto;
    }
    header {
      text-align: center;
      margin-bottom: 40px;
      padding: 20px 0;
      border-bottom: 1px solid #ddd;
    }
    h1 {
      margin: 0;
      color: var(--dark);
    }
    .lead {
      color: var(--gray);
      margin-top: 10px;
    }
    .card, .summary-card {
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      padding: 25px;
      margin-bottom: 30px;
    }
    .card-title {
      margin-top: 0;
      border-bottom: 1px solid #eee;
      padding-bottom: 10px;
      color: var(--dark);
    }
    .summary-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
    }
    .summary-title {
      font-size: 1.1rem;
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 15px;
    }
    .summary-value {
      font-size: 1.8rem;
      font-weight: 700;
    }
    .pemasukan { color: var(--success); }
    .pengeluaran { color: var(--danger); }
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
      border-color: var(--primary);
      box-shadow: 0 0 0 2px rgba(52,152,219,0.2);
    }
    .btn {
      padding: 10px 20px;
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
      text-decoration: none;
    }
    .btn:hover { background: #00008b; }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    th {
      background-color: var(--dark);
      color: white;
      font-weight: 600;
    }
    tr:hover { background-color: #f9f9f9; }
    .badge {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
      color: white;
    }
    .badge-success { background-color: var(--success); }
    .badge-danger { background-color: var(--danger); }
    .action-btns {
      display: flex;
      gap: 5px;
    }
    .btn-sm {
      padding: 5px 10px;
      font-size: 14px;
    }
    .btn-warning { background-color: var(--warning); }
    .btn-danger { background-color: var(--danger); }
    .btn-warning:hover { background-color: #e67e22; }
    .btn-danger:hover { background-color: #c0392b; }
    .search-container {
      margin-bottom: 20px;
      display: flex;
      gap: 10px;
    }
    .search-input {
      flex: 1;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
    }
    .pagination {
      display: flex;
      justify-content: center;
      margin-top: 20px;
      gap: 5px;
    }
    .pagination a {
      padding: 8px 12px;
      background: white;
      border: 1px solid #ddd;
      border-radius: 4px;
      text-decoration: none;
      color: var(--dark);
    }
    .pagination a.active {
      background: var(--primary);
      color: white;
    }
    .pagination a:hover:not(.active) {
      background: #f1f1f1;
    }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <h1>Sistem Pencatatan Keuangan Pribadi</h1>
      <p class="lead">Kelola pemasukan dan pengeluaran Anda dengan mudah</p>
    </header>

    <div class="summary-container">
      <?php
        // PDO version - Get total for pemasukan
        $stmt = $conn->query("SELECT SUM(jumlah) as total FROM transaksi WHERE jenis = 'Pemasukan'");
        $pemasukan = $stmt->fetch()['total'] ?? 0;
        
        // PDO version - Get total for pengeluaran
        $stmt = $conn->query("SELECT SUM(jumlah) as total FROM transaksi WHERE jenis = 'Pengeluaran'");
        $pengeluaran = $stmt->fetch()['total'] ?? 0;
        
        $saldo = $pemasukan - $pengeluaran;
      ?>
      <div class="summary-card">
        <div class="summary-title">Total Pemasukan</div>
        <div class="summary-value pemasukan">Rp <?= number_format($pemasukan, 2, ',', '.'); ?></div>
      </div>
      <div class="summary-card">
        <div class="summary-title">Total Pengeluaran</div>
        <div class="summary-value pengeluaran">Rp <?= number_format($pengeluaran, 2, ',', '.'); ?></div>
      </div>
      <div class="summary-card">
        <div class="summary-title">Saldo</div>
        <div class="summary-value <?= $saldo >= 0 ? 'pemasukan' : 'pengeluaran' ?>">Rp <?= number_format($saldo, 2, ',', '.'); ?></div>
      </div>
    </div>

    <div class="card">
      <h2 class="card-title">Tambah Transaksi Baru</h2>
      <form id="transactionForm" action="tambah.php" method="POST">
        <div class="form-group">
          <label for="tanggal">Tanggal</label>
          <input type="date" id="tanggal" name="tanggal" required>
        </div>
        <div class="form-group">
          <label for="keterangan">Keterangan</label>
          <input type="text" id="keterangan" name="keterangan" required>
        </div>
        <div class="form-group">
          <label for="jenis">Jenis</label>
          <select id="jenis" name="jenis" required>
            <option value="Pemasukan">Pemasukan</option>
            <option value="Pengeluaran">Pengeluaran</option>
          </select>
        </div>
        <div class="form-group">
          <label for="jumlah">Jumlah (Rp)</label>
          <input type="number" id="jumlah" name="jumlah" step="0.01" required>
        </div>
        <button type="submit" class="btn">Tambah Transaksi</button>
      </form>
    </div>

    <div class="card">
    <h2 class="card-title">Daftar Transaksi</h2>
    <div class="search-container">
        <div class="search-wrapper">
        <input type="text" id="searchInput" class="search-input" placeholder="🔍 Cari transaksi...">
        </div>
        <select id="filterJenis">
        <option value="Semua">Semua Jenis</option>
        <option value="Pemasukan">Pemasukan</option>
        <option value="Pengeluaran">Pengeluaran</option>
        </select>
    </div>
    </div>

      <table id="transactionsTable">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Jenis</th>
            <th>Jumlah (Rp)</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
            // PDO version - Get all transactions
            $stmt = $conn->query("SELECT * FROM transaksi ORDER BY tanggal DESC");
            $no = 1;
            while ($row = $stmt->fetch()) {
              echo "<tr>
                <td><?php echo $no++; ?></td>
                <td>{$row['tanggal']}</td>
                <td>".htmlspecialchars($row['keterangan'])."</td>
                <td><span class='badge ".($row['jenis'] == 'Pemasukan' ? 'badge-success' : 'badge-danger')."'>{$row['jenis']}</span></td>
                <td class='".($row['jenis'] == 'Pemasukan' ? 'pemasukan' : 'pengeluaran')."'>".number_format($row['jumlah'], 2, ',', '.')."</td>
                <td class='action-btns'>
                  <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                  <a href='hapus.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirmDelete()'>Hapus</a>
                </td>
              </tr>";
            }
          ?>
        </tbody>
      </table>
      <div class="pagination" id="pagination"></div>
    </div>
  </div>

  <script>
    const searchInput = document.getElementById('searchInput');
    const filterJenis = document.getElementById('filterJenis');
    const tableRows = Array.from(document.querySelectorAll('#transactionsTable tbody tr'));
    const pagination = document.getElementById('pagination');
    const rowsPerPage = 10;
    let currentPage = 1;

    function filterRows() {
      const keyword = searchInput.value.toLowerCase();
      const jenis = filterJenis.value;
      return tableRows.filter(row => {
        const ket = row.cells[2].textContent.toLowerCase();
        const jns = row.cells[3].textContent.trim();
        return ket.includes(keyword) && (jenis === 'Semua' || jns === jenis);
      });
    }

    function renderTable(page = 1) {
      const filtered = filterRows();
      const totalPages = Math.ceil(filtered.length / rowsPerPage);
      tableRows.forEach(row => row.style.display = 'none');
      const start = (page - 1) * rowsPerPage;
      const end = start + rowsPerPage;
      filtered.slice(start, end).forEach(row => row.style.display = '');
      pagination.innerHTML = '';
      for (let i = 1; i <= totalPages; i++) {
        const link = document.createElement('a');
        link.href = '#';
        link.textContent = i;
        if (i === page) link.classList.add('active');
        link.addEventListener('click', e => {
          e.preventDefault();
          currentPage = i;
          renderTable(i);
        });
        pagination.appendChild(link);
      }
    }

    searchInput.addEventListener('input', () => renderTable(1));
    filterJenis.addEventListener('change', () => renderTable(1));
    document.getElementById('tanggal').valueAsDate = new Date();
    document.getElementById('transactionForm').addEventListener('submit', function (e) {
      const jumlah = parseFloat(document.getElementById('jumlah').value);
      const ket = document.getElementById('keterangan').value.trim();
      if (jumlah <= 0 || ket.length < 3) {
        alert('Jumlah harus > 0 dan keterangan min. 3 karakter');
        e.preventDefault();
      }
    });
    function confirmDelete() {
      return confirm('Apakah Anda yakin ingin menghapus transaksi ini?');
    }

    // Initial load
    renderTable();
  </script>
</body>
</html>