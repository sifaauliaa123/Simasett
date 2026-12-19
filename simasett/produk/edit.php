<?php
session_start();
require_once "../config/koneksi.php";

$error = "";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $_SESSION['pesan'] = "ID produk tidak valid!";
    $_SESSION['tipe'] = "error";
    header("Location: index.php");
    exit;
}

// Mengambil data produk
$stmt = mysqli_prepare($conn,
    "SELECT nama_produk, harga, stok FROM produk WHERE id_produk = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $nama, $harga, $stok);

$ada = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (!$ada) {
    $_SESSION['pesan'] = "Produk tidak ditemukan!";
    $_SESSION['tipe'] = "error";
    header("Location: index.php");
    exit;
}

// Proses update produk
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama_baru = trim($_POST["nama_produk"] ?? "");
    $harga_input = $_POST["harga"] ?? "";
    $stok_input = $_POST["stok"] ?? "";

    $harga_baru = filter_var($harga_input, FILTER_VALIDATE_INT);
    $stok_baru = filter_var($stok_input, FILTER_VALIDATE_INT);

    if ($nama_baru === "") {
        $error = "Nama produk wajib diisi.";
    } elseif (strlen($nama_baru) > 100) {
        $error = "Nama produk maksimal 100 karakter.";
    } elseif ($harga_baru === false || $harga_baru < 0) {
        $error = "Harga harus angka dan tidak boleh negatif.";
    } elseif ($stok_baru === false || $stok_baru < 0) {
        $error = "Stok harus angka dan tidak boleh negatif.";
    } else {

        $update = mysqli_prepare($conn,
            "UPDATE produk
             SET nama_produk = ?, harga = ?, stok = ?
             WHERE id_produk = ?"
        );

        mysqli_stmt_bind_param(
            $update, "siii",
            $nama_baru, $harga_baru, $stok_baru, $id
        );

        if (mysqli_stmt_execute($update)) {

            $_SESSION['pesan'] = "Produk berhasil diperbarui!";
            $_SESSION['tipe'] = "success";

            mysqli_stmt_close($update);
            header("Location: index.php");
            exit;

        } else {
            $error = "Gagal memperbarui produk.";
        }

        mysqli_stmt_close($update);
    }

    $nama = $nama_baru;
    $harga = $harga_input;
    $stok = $stok_input;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Produk - SIMASETT</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #1e293b;
        }

        .page-header {
            background: #0f766e;
            color: white;
            padding: 32px 0 80px;
        }

        .page-header h3 {
            font-weight: 800;
        }

        .page-header p {
            color: #ccfbf1;
            margin-bottom: 0;
        }

        .back-link {
            color: #ccfbf1;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            color: white;
        }

        .form-wrapper {
            max-width: 760px;
            margin: -50px auto 0;
            position: relative;
        }

        .form-card {
            background: white;
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.07);
        }

        .form-card-header {
            padding: 25px 30px;
            background: #f0fdfa;
            border-bottom: 1px solid #ccfbf1;
        }

        .form-card-body {
            padding: 30px;
        }

        .form-icon {
            width: 52px;
            height: 52px;
            background: #0f766e;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 23px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
        }

        .form-control {
            padding: 12px 14px;
            border-radius: 9px;
            border-color: #cbd5e1;
        }

        .form-control:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.13);
        }

        .input-group-text {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f766e;
            padding: 0 15px;
        }

        .btn-save {
            background: #0f766e;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 11px 20px;
            font-weight: 600;
        }

        .btn-save:hover {
            background: #115e59;
            color: white;
        }

        .btn-cancel {
            border-radius: 9px;
            padding: 11px 20px;
            font-weight: 600;
        }

        .field-note {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 6px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
            margin: 25px 0;
        }

        @media (max-width: 576px) {
            .page-header {
                padding: 25px 0 70px;
            }

            .form-card-header,
            .form-card-body {
                padding: 20px;
            }

            .form-wrapper {
                margin-left: 12px;
                margin-right: 12px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions a,
            .form-actions button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header class="page-header">
    <div class="container">

        <a href="index.php" class="back-link">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Produk
        </a>

        <div class="mt-4">
            <h3>
                <i class="bi bi-box-seam me-2"></i>
                Edit Produk
            </h3>

            <p>
                Perbarui informasi produk yang tersimpan di SIMASETT.
            </p>
        </div>

    </div>
</header>

<!-- FORM EDIT -->
<div class="container">

    <div class="form-wrapper">

        <div class="form-card">

            <div class="form-card-header">

                <div class="d-flex align-items-center gap-3">

                    <div class="form-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">
                            Informasi Produk
                        </h5>

                        <small class="text-muted">
                            Silakan perbarui detail produk berikut.
                        </small>
                    </div>

                </div>

            </div>

            <div class="form-card-body">

                <form method="POST">

                    <!-- NAMA PRODUK -->
                    <div class="mb-4">

                        <label class="form-label">
                            Nama Produk
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-box"></i>
                            </span>

                            <input
                                type="text"
                                name="nama_produk"
                                class="form-control"
                                placeholder="Masukkan nama produk"
                                maxlength="100"
                                value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >

                        </div>

                        <div class="field-note">
                            Nama produk maksimal 100 karakter.
                        </div>

                    </div>

                    <!-- HARGA -->
                    <div class="mb-4">

                        <label class="form-label">
                            Harga Produk (Rp)
                        </label>

                        <div class="input-group">

                            <span class="input-group-text fw-bold">
                                Rp
                            </span>

                            <input
                                type="number"
                                name="harga"
                                class="form-control"
                                placeholder="Masukkan harga produk"
                                min="0"
                                step="1"
                                value="<?= htmlspecialchars((string)$harga, ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >

                        </div>

                        <div class="field-note">
                            Harga harus berupa angka dan tidak boleh negatif.
                        </div>

                    </div>

                    <!-- STOK -->
                    <div class="mb-4">

                        <label class="form-label">
                            Jumlah Stok
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-stack"></i>
                            </span>

                            <input
                                type="number"
                                name="stok"
                                class="form-control"
                                placeholder="Masukkan jumlah stok"
                                min="0"
                                step="1"
                                value="<?= htmlspecialchars((string)$stok, ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >

                        </div>

                        <div class="field-note">
                            Jumlah stok harus berupa angka dan tidak boleh negatif.
                        </div>

                    </div>

                    <!-- TOMBOL -->
                    <div class="d-flex justify-content-between align-items-center gap-2 pt-3 border-top form-actions">

                        <a href="index.php" class="btn btn-outline-secondary btn-cancel">
                            <i class="bi bi-x-circle me-1"></i>
                            Batal
                        </a>

                        <button type="submit" class="btn btn-save">
                            <i class="bi bi-check-circle me-1"></i>
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

        <div class="footer">
            &copy; <?= date("Y") ?> SIMASETT. Sistem Manajemen Data.
        </div>

    </div>

</div>

<?php if ($error !== ""): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: <?= json_encode($error) ?>,
    confirmButtonColor: '#0f766e'
});
</script>
<?php endif; ?>

</body>
</html>
