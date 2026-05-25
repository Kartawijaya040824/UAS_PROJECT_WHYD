<?php
// index.php
// Halaman utama: Tabel data barang dengan Bootstrap 5
include 'config/koneksi.php';

// Fungsi format rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Pencarian barang
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$sql = "SELECT b.*, s.nama_supplier FROM barang b JOIN supplier s ON b.id_supplier = s.id_supplier ";
if ($cari != '') {
    $sql .= "WHERE b.nama_barang LIKE ? ";
}
$sql .= "ORDER BY b.id_barang DESC";

$stmt = $conn->prepare($sql);
if ($cari != '') {
    $param = "%$cari%";
    $stmt->bind_param('s', $param);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Barang - Pergudangan Market Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="custom_theme.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container mt-4">
    <h3>Data Barang</h3>
    <form class="row mb-3" method="get">
        <div class="col-md-4">
            <input type="text" name="cari" class="form-control" placeholder="Cari nama barang..." value="<?= htmlspecialchars($cari) ?>">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary" type="submit">Cari</button>
        </div>
        <div class="col-md-6 text-end">
            <a href="tambah_barang.php" class="btn btn-success">+ Tambah Barang</a>
        </div>
    </form>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Kode Barang</th>
                <th>Kategori</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Supplier</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['kode_barang']) ?></td>
                <td><?= htmlspecialchars($row['kategori']) ?></td>
                <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                <td><?= formatRupiah($row['harga']) ?></td>
                <td><?= $row['stok'] ?></td>
                <td><?= htmlspecialchars($row['nama_supplier']) ?></td>
                <td>
                    <a href="edit_barang.php?id=<?= $row['id_barang'] ?>" class="btn btn-warning btn-sm" title="Edit">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="hapus_barang.php?id=<?= $row['id_barang'] ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin hapus barang ini?')">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
