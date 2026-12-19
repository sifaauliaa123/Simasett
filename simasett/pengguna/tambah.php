<?php
session_start();
require_once "../config/koneksi.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || $email === "") {
        $error = "Nama dan email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {

        $sql = mysqli_prepare($conn,
            "INSERT INTO pengguna (nama, email) VALUES (?, ?)"
        );

        mysqli_stmt_bind_param($sql, "ss", $nama, $email);

        if (mysqli_stmt_execute($sql)) {
            $_SESSION['pesan'] = "Pengguna berhasil ditambahkan!";
            $_SESSION['tipe'] = "success";

            mysqli_stmt_close($sql);
            header("Location: index.php");
            exit;
        } else {
            if (mysqli_stmt_errno($sql) == 1062) {
                $error = "Email sudah digunakan!";
            } else {
                $error = "Gagal menyimpan data pengguna.";
            }
        }

        mysqli_stmt_close($sql);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pengguna - SIMASET</title>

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

        .top-section {
            background: #0f766e;
            padding: 30px 0 85px;
            color: white;
        }

        .top-section h3 {
            font-weight: 800;
        }

        .top-section p {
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

        .form-container {
            max-width: 850px;
            margin: -55px auto 0;
            position: relative;
            padding-bottom: 30px;
        }

        .form-panel {
            background: white;
            border-radius: 16px;
            border: none;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.07);
            overflow: hidden;
        }

        .form-panel-header {
            padding: 25px 30px;
            background: #f0fdfa;
            border-bottom: 1px solid #ccfbf1;
        }

        .form-panel-body {
            padding: 30px;
        }

        .illustration {
            width: 52px;
            height: 52px;
            background: #0f766e;
            color: white;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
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
            border-radius: 9px 0 0 9px;
            padding: 0 15px;
        }

        .btn-submit {
            background: #0f766e;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 11px 20px;
            font-weight: 600;
        }

        .btn-submit:hover {
            background: #115e59;
            color: white;
        }

        .btn-cancel {
            border-radius: 9px;
            padding: 11px 20px;
            font-weight: 600;
        }

        .form-note {
            background: #f0fdfa;
            border-radius: 10px;
            padding: 13px 15px;
            color: #0f766e;
            font-size: 13px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
            margin-top: 25px;
        }

        @media (max-width: 576px) {
            .top-section {
                padding: 24px 0 75px;
            }

            .form-panel-header,
            .form-panel-body {
                padding: 20px;
            }

            .form-container {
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

<!-- BAGIAN HEADER -->
<section class="top-section">
    <div class="container">

        <a href="index.php" class="back-link">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Daftar Pengguna
        </a>

        <div class="mt-4">
            <h3>
                <i class="bi bi-person-plus-fill me-2"></i>
                Tambah Pengguna
            </h3>

            <p>
                Tambahkan informasi pengguna baru ke dalam SIMASET.
            </p>
        </div>

    </div>
</section>

<!-- FORM INPUT -->
<div class="container">

    <div class="form-container">

        <div class="form-panel">

            <div class="form-panel-header">

                <div class="d-flex align-items-center gap-3">

                    <div class="illustration">
                        <i class="bi bi-person-plus"></i>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">
                            Formulir Pengguna Baru
                        </h5>

                        <small class="text-muted">
                            Lengkapi informasi berikut untuk menyimpan data.
                        </small>
                    </div>

                </div>

            </div>

            <div class="form-panel-body">

                <form method="POST">

                    <!-- NAMA -->
                    <div class="mb-4">

                        <label class="form-label">
                            Nama Lengkap
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>

                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                placeholder="Masukkan nama lengkap"
                                maxlength="100"
                                value="<?= htmlspecialchars($_POST['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >

                        </div>

                        <small class="text-muted">
                            Masukkan nama lengkap pengguna.
                        </small>

                    </div>

                    <!-- EMAIL -->
                    <div class="mb-4">

                        <label class="form-label">
                            Alamat Email
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-envelope"></i>
                            </span>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="contoh@email.com"
                                maxlength="100"
                                value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >

                        </div>

                        <small class="text-muted">
                            Gunakan alamat email yang masih aktif.
                        </small>

                    </div>

                    <!-- INFORMASI -->
                    <div class="form-note mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Pastikan nama dan email sudah benar sebelum menyimpan data.
                    </div>

                    <!-- TOMBOL -->
                    <div class="d-flex justify-content-between align-items-center gap-2 pt-3 border-top form-actions">

                        <a href="index.php" class="btn btn-outline-secondary btn-cancel">
                            <i class="bi bi-x-circle me-1"></i>
                            Batal
                        </a>

                        <button type="submit" class="btn btn-submit">
                            <i class="bi bi-check-circle me-1"></i>
                            Simpan Pengguna
                        </button>

                    </div>

                </form>

            </div>

        </div>

        <div class="footer">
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
