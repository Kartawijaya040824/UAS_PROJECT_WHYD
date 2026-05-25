<?php
// tambah_supplier.php
// Form tambah supplier dengan validasi dan prepared statement
include 'config/koneksi.php';

$err = $sukses = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_supplier = trim($_POST['kode_supplier']);
    $nama_supplier = trim($_POST['nama_supplier']);
    $alamat = trim($_POST['alamat']);
    $kota = trim($_POST['kota']);
    $telepon = trim($_POST['telepon']);

    // Validasi
    if ($kode_supplier == '' || $nama_supplier == '' || $alamat == '' || $kota == '' || $telepon == '') {
        $err = 'Semua field wajib diisi!';
    } elseif (!preg_match('/^[0-9]+$/', $telepon)) {
        $err = 'Nomor telepon hanya boleh angka!';
    } else {
        // Cek kode supplier unik
        $cek = $conn->prepare("SELECT id_supplier FROM supplier WHERE kode_supplier = ?");
        $cek->bind_param('s', $kode_supplier);
        $cek->execute();
        $cek->store_result();
        if ($cek->num_rows > 0) {
            $err = 'Kode supplier sudah terdaftar!';
        } else {
            // Insert supplier
            $stmt = $conn->prepare("INSERT INTO supplier (kode_supplier, nama_supplier, alamat, kota, telepon) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('sssss', $kode_supplier, $nama_supplier, $alamat, $kota, $telepon);
            if ($stmt->execute()) {
                $sukses = 'Supplier berhasil ditambahkan!';
                $kode_supplier = $nama_supplier = $alamat = $kota = $telepon = '';
            } else {
                $err = 'Gagal menambah supplier!';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="custom_theme.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container mt-4">
    <h3>Tambah Supplier</h3>
    <?php if($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
    <?php if($sukses): ?><div class="alert alert-success"><?= $sukses ?></div><?php endif; ?>
    <form method="post" class="row g-3">
        <div class="col-md-4">
            <label>Kode Supplier</label>
            <input type="text" name="kode_supplier" class="form-control" value="<?= isset($kode_supplier)?htmlspecialchars($kode_supplier):'' ?>">
        </div>
        <div class="col-md-4">
            <label>Nama Supplier</label>
            <input type="text" name="nama_supplier" class="form-control" value="<?= isset($nama_supplier)?htmlspecialchars($nama_supplier):'' ?>">
        </div>
        <div class="col-md-4">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="<?= isset($alamat)?htmlspecialchars($alamat):'' ?>">
        </div>
        <div class="col-md-4">
            <label>Kota</label>
            <input type="text" name="kota" class="form-control" value="<?= isset($kota)?htmlspecialchars($kota):'' ?>">
        </div>
        <div class="col-md-4">
            <label>Telepon</label>
            <input type="text" name="telepon" class="form-control" value="<?= isset($telepon)?htmlspecialchars($telepon):'' ?>">
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a href="data_supplier.php" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
</body>
</html>
