<?php
// hapus_barang.php
// Hapus data barang dengan prepared statement dan konfirmasi
include 'config/koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    // Hapus barang
    $stmt = $conn->prepare("DELETE FROM barang WHERE id_barang = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        header('Location: index.php?msg=hapus_sukses');
        exit;
    } else {
        header('Location: index.php?msg=hapus_gagal');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>
