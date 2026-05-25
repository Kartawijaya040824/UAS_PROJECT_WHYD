<?php
// data_supplier.php
// Tabel data supplier dengan Bootstrap dan aksi edit/hapus
include 'config/koneksi.php';

$sql = "SELECT * FROM supplier ORDER BY id_supplier DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="custom_theme.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container mt-4">
    <h3>Data Supplier</h3>
    <div class="mb-3 text-end">
        <a href="tambah_supplier.php" class="btn btn-success">+ Tambah Supplier</a>
    </div>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Kode Supplier</th>
                <th>Nama Supplier</th>
                <th>Alamat</th>
                <th>Kota</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['kode_supplier']) ?></td>
                <td><?= htmlspecialchars($row['nama_supplier']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <td><?= htmlspecialchars($row['kota']) ?></td>
                <td><?= htmlspecialchars($row['telepon']) ?></td>
                <td>
                    <a href="edit_supplier.php?id=<?= $row['id_supplier'] ?>" class="btn btn-warning btn-sm" title="Edit">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="hapus_supplier.php?id=<?= $row['id_supplier'] ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin hapus supplier ini?')">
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
