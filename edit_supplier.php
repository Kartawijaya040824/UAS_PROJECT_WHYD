<?php
// edit_supplier.php
// Form edit supplier dengan validasi dan prepared statement
include 'config/koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: data_supplier.php');
    exit;
}

// Ambil data supplier
$stmt = $conn->prepare("SELECT * FROM supplier WHERE id_supplier = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$supplier = $res->fetch_assoc();
if (!$supplier) {
    header('Location: data_supplier.php');
    exit;
}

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
        // Cek kode supplier unik (kecuali data ini)
        $cek = $conn->prepare("SELECT id_supplier FROM supplier WHERE kode_supplier = ? AND id_supplier != ?");
        $cek->bind_param('si', $kode_supplier, $id);
        $cek->execute();
        $cek->store_result();
        if ($cek->num_rows > 0) {
            $err = 'Kode supplier sudah terdaftar!';
        } else {
            // Update supplier
            $stmt = $conn->prepare("UPDATE supplier SET kode_supplier=?, nama_supplier=?, alamat=?, kota=?, telepon=? WHERE id_supplier=?");
            $stmt->bind_param('sssssi', $kode_supplier, $nama_supplier, $alamat, $kota, $telepon, $id);
            if ($stmt->execute()) {
                $sukses = 'Supplier berhasil diupdate!';
                $supplier = [
                    'kode_supplier' => $kode_supplier,
                    'nama_supplier' => $nama_supplier,
                    'alamat' => $alamat,
                    'kota' => $kota,
                    'telepon' => $telepon
                ];
            } else {
                $err = 'Gagal update supplier!';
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
    <title>Edit Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="custom_theme.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container mt-4">
    <h3>Edit Supplier</h3>
    <?php if($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
    <?php if($sukses): ?><div class="alert alert-success"><?= $sukses ?></div><?php endif; ?>
    <form method="post" class="row g-3">
        <div class="col-md-4">
            <label>Kode Supplier</label>
            <input type="text" name="kode_supplier" class="form-control" value="<?= htmlspecialchars($supplier['kode_supplier']) ?>">
        </div>
        <div class="col-md-4">
            <label>Nama Supplier</label>
            <input type="text" name="nama_supplier" class="form-control" value="<?= htmlspecialchars($supplier['nama_supplier']) ?>">
        </div>
        <div class="col-md-4">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($supplier['alamat']) ?>">
        </div>
        <div class="col-md-4">
            <label>Kota</label>
            <input type="text" name="kota" class="form-control" value="<?= htmlspecialchars($supplier['kota']) ?>">
        </div>
        <div class="col-md-4">
            <label>Telepon</label>
            <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($supplier['telepon']) ?>">
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit">Update</button>
            <a href="data_supplier.php" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
</body>
</html>
