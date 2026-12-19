<?php
session_start();
require_once "../config/koneksi.php";

// Memastikan permintaan menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['pesan'] = "Permintaan tidak diizinkan!";
    $_SESSION['tipe'] = "error";
    header("Location: index.php");
    exit;
}

// Validasi ID produk
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $_SESSION['pesan'] = "ID produk tidak valid!";
    $_SESSION['tipe'] = "error";
    header("Location: index.php");
    exit;
}

// Menghapus produk menggunakan Prepared Statements
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM produk WHERE id_produk = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['pesan'] = "Data produk berhasil dihapus!";
        $_SESSION['tipe'] = "success";
    } else {
        $_SESSION['pesan'] = "Data produk tidak ditemukan!";
        $_SESSION['tipe'] = "error";
    }

} else {
    $_SESSION['pesan'] = "Terjadi kesalahan saat menghapus produk!";
    $_SESSION['tipe'] = "error";
}

mysqli_stmt_close($stmt);

header("Location: index.php");
exit;
?>
