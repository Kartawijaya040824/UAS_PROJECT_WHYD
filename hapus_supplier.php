<?php
// hapus_supplier.php
// Hapus supplier hanya jika tidak digunakan barang
include 'config/koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    // Cek apakah supplier dipakai barang
    $cek = $conn->prepare("SELECT COUNT(*) FROM barang WHERE id_supplier = ?");
    $cek->bind_param('i', $id);
    $cek->execute();
    $cek->bind_result($jml);
    $cek->fetch();
    $cek->close();
    if ($jml > 0) {
        header('Location: data_supplier.php?msg=gagal_hapus_dipakai');
        exit;
    } else {
        // Hapus supplier
        $stmt = $conn->prepare("DELETE FROM supplier WHERE id_supplier = ?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            header('Location: data_supplier.php?msg=hapus_sukses');
            exit;
        } else {
            header('Location: data_supplier.php?msg=hapus_gagal');
            exit;
        }
    }
} else {
    header('Location: data_supplier.php');
    exit;
}
?>
