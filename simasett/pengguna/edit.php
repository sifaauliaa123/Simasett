<?php
session_start();
require_once "../config/koneksi.php";

$error = "";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $_SESSION['pesan'] = "ID pengguna tidak valid!";
    $_SESSION['tipe'] = "error";
    header("Location: index.php");
    exit;
}

// Mengambil data pengguna
$stmt = mysqli_prepare($conn,
    "SELECT nama, email FROM pengguna WHERE id_pengguna = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $nama, $email);

$ada = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (!$ada) {
    $_SESSION['pesan'] = "Data pengguna tidak ditemukan!";
    $_SESSION['tipe'] = "error";
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama_baru = trim($_POST["nama"] ?? "");
    $email_baru = trim($_POST["email"] ?? "");

    if ($nama_baru === "" || $email_baru === "") {
        $error = "Nama dan email wajib diisi.";
    } elseif (!filter_var($email_baru, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {

        $update = mysqli_prepare($conn,
            "UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?"
        );

        mysqli_stmt_bind_param(
            $update, "ssi", $nama_baru, $email_baru, $id
        );

        if (mysqli_stmt_execute($update)) {
            $_SESSION['pesan'] = "Data pengguna berhasil diperbarui!";
            $_SESSION['tipe'] = "success";

            mysqli_stmt_close($update);
            header("Location: index.php");
            exit;
        } else {
            if (mysqli_stmt_errno($update) == 1062) {
                $error = "Email sudah digunakan pengguna lain!";
            } else {
                $error = "Gagal memperbarui data.";
            }
        }

        mysqli_stmt_close($update);
    }

    $nama = $nama_baru;
    $email = $email_baru;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Pengguna - SIMASET</title>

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
            padding: 35px 0 75px;
        }

        .page-header h3 {
            font-weight: 800;
        }

        .page-header p {
            color: #ccfbf1;
            margin-bottom: 0;
        }

        .form-wrapper {
            max-width: 700px;
            margin: -45px auto 0;
            position: relative;
        }

        .form-card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.07);
            overflow: hidden;
        }

        .form-card-header {
            padding: 24px 28px;
            border-bottom: 1px solid #e2e8f0;
        }

        .form-card-body {
            padding: 28px;
        }

        .form-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ccfbf1;
            color: #0f766e;
            border-radius: 13px;
            font-size: 22px;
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

        .back-link {
            color: #0f766e;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .back-link:hover {
            color: #115e59;
        }

        .page-footer {
            color: #94a3b8;
            font-size: 13px;
        }

        @media (max-width: 576px) {
            .page-header {
                padding: 25px 0 65px;
            }

            .form-card-header,
            .form-card-body {
                padding: 20px;
            }

            .form-wrapper {
                margin-left: 12px;
                margin-right: 12px;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header class="page-header">
    <div class="container">

        <a href="index.php" class="text-white text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Pengguna
        </a>

        <div class="mt-4">
            <h3>
                <i class="bi bi-person-gear me-2"></i>
                Edit Pengguna
            </h3>

            <p>
                Perbarui informasi pengguna yang tersimpan dalam sistem.
            </p>
        </div>

    </div>
</header>

<!-- FORM -->
<div class="container">

    <div class="form-wrapper">

        <div class="form-card">

            <div class="form-card-header">
                <div class="d-flex align-items-center gap-3">

                    <div class="form-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">Informasi Pengguna</h5>
                        <small class="text-muted">
                            Silakan periksa dan ubah data berikut.
                        </small>
                    </div>

                </div>
            </div>

            <div class="form-card-body">

                <form method="POST">

                    <div class="mb-4">
                        <label class="form-label">
                            Nama Lengkap
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-person text-secondary"></i>
                            </span>

                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                placeholder="Masukkan nama lengkap"
                                maxlength="100"
                                value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            Alamat Email
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-envelope text-secondary"></i>
                            </span>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="contoh@email.com"
                                maxlength="100"
                                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-3 border-top">

                        <a href="index.php" class="back-link">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>

                        <div class="d-flex gap-2">

                            <a href="index.php" class="btn btn-outline-secondary btn-cancel">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-check2-circle me-1"></i>
                                Simpan Perubahan
                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        <div class="text-center page-footer mt-4 mb-4">
            &copy; <?= date("Y") ?> SIMASET. Sistem Manajemen Data.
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
