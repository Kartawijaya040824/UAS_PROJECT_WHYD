<?php
// edit_barang.php
// Form edit barang dengan validasi dan prepared statement
include 'config/koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Ambil data barang
$stmt = $conn->prepare("SELECT * FROM barang WHERE id_barang = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$barang = $res->fetch_assoc();
if (!$barang) {
    header('Location: index.php');
    exit;
}

// Ambil data supplier untuk dropdown
$suppliers = $conn->query("SELECT id_supplier, nama_supplier FROM supplier ORDER BY nama_supplier");

$err = $sukses = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_barang = trim($_POST['kode_barang']);
    $kategori = trim($_POST['kategori']);
    $nama_barang = trim($_POST['nama_barang']);
    $harga = trim($_POST['harga']);
    $stok = trim($_POST['stok']);
    $id_supplier = $_POST['id_supplier'];

    // Validasi
    if ($kode_barang == '' || $kategori == '' || $nama_barang == '' || $harga == '' || $stok == '' || $id_supplier == '') {
        $err = 'Semua field wajib diisi!';
    } elseif (!is_numeric($harga) || $harga < 0) {
        $err = 'Harga harus angka dan tidak boleh minus!';
    } elseif (!is_numeric($stok) || $stok < 0) {
        $err = 'Stok harus angka dan tidak boleh minus!';
    } else {
        // Cek kode barang unik (kecuali data ini)
        $cek = $conn->prepare("SELECT id_barang FROM barang WHERE kode_barang = ? AND id_barang != ?");
        $cek->bind_param('si', $kode_barang, $id);
        $cek->execute();
        $cek->store_result();
        if ($cek->num_rows > 0) {
            $err = 'Kode barang sudah terdaftar!';
        } else {
            // Update barang
            $stmt = $conn->prepare("UPDATE barang SET kode_barang=?, kategori=?, nama_barang=?, harga=?, stok=?, id_supplier=? WHERE id_barang=?");
            $stmt->bind_param('sssiiii', $kode_barang, $kategori, $nama_barang, $harga, $stok, $id_supplier, $id);
            if ($stmt->execute()) {
                $sukses = 'Barang berhasil diupdate!';
                // Refresh data
                $barang = [
                    'kode_barang' => $kode_barang,
                    'kategori' => $kategori,
                    'nama_barang' => $nama_barang,
                    'harga' => $harga,
                    'stok' => $stok,
                    'id_supplier' => $id_supplier
                ];
            } else {
                $err = 'Gagal update barang!';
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
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="custom_theme.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container mt-4">
    <h3>Edit Barang</h3>
    <?php if($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
    <?php if($sukses): ?><div class="alert alert-success"><?= $sukses ?></div><?php endif; ?>
    <form method="post" class="row g-3">
        <div class="col-md-4">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" class="form-control" value="<?= htmlspecialchars($barang['kode_barang']) ?>">
        </div>
        <div class="col-md-4">
            <label>Kategori</label>
            <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($barang['kategori']) ?>">
        </div>
        <div class="col-md-4">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($barang['nama_barang']) ?>">
        </div>
        <div class="col-md-4">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" min="0" value="<?= htmlspecialchars($barang['harga']) ?>">
        </div>
        <div class="col-md-4">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" min="0" value="<?= htmlspecialchars($barang['stok']) ?>">
        </div>
        <div class="col-md-4">
            <label>Supplier</label>
            <select name="id_supplier" class="form-control">
                <option value="">- Pilih Supplier -</option>
                <?php foreach($suppliers as $sup): ?>
                <option value="<?= $sup['id_supplier'] ?>" <?= ($barang['id_supplier']==$sup['id_supplier'])?'selected':'' ?>><?= htmlspecialchars($sup['nama_supplier']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit">Update</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
</body>
</html>
