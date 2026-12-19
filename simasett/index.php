<?php
require_once "config/koneksi.php";

// Menghitung jumlah pengguna
$stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM pengguna");
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $total_pengguna);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// Menghitung jumlah produk
$stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM produk");
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $total_produk);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard SIMASET</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #1e293b;
        }

        .sidebar {
            min-height: 100vh;
            background: #0f766e;
            padding: 28px 18px;
            color: white;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            font-size: 12px;
            color: #ccfbf1;
            margin-bottom: 38px;
        }

        .menu-label {
            font-size: 11px;
            font-weight: 700;
            color: #99f6e4;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #ccfbf1;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 9px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #115e59;
            color: white;
        }

        .sidebar a i {
            font-size: 18px;
        }

        .main-content {
            padding: 32px;
        }

        .topbar {
            background: white;
            padding: 18px 24px;
            border-radius: 14px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .welcome-text {
            color: #64748b;
            font-size: 14px;
        }

        .admin-label {
            background: #ccfbf1;
            color: #0f766e;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
        }

        .section-title {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 25px;
            height: 100%;
            box-shadow: 0 3px 15px rgba(15, 23, 42, 0.04);
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }

        .stat-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 25px;
        }

        .user-icon {
            background: #dbeafe;
            color: #2563eb;
        }

        .product-icon {
            background: #ffedd5;
            color: #ea580c;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 800;
            margin: 12px 0 3px;
            color: #0f172a;
        }

        .stat-description {
            color: #64748b;
            font-size: 13px;
        }

        .info-card {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(15, 23, 42, 0.04);
        }

        .info-icon {
            width: 45px;
            height: 45px;
            background: #ccfbf1;
            color: #0f766e;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        footer {
            color: #94a3b8;
            font-size: 13px;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
                padding: 22px;
            }

            .brand-subtitle {
                margin-bottom: 20px;
            }

            .main-content {
                padding: 18px;
            }

            .topbar {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <aside class="col-md-3 col-lg-2 sidebar">

            <div class="brand">
                <i class="bi bi-layers-fill"></i>
                SIMASET
            </div>

            <div class="brand-subtitle">
                Sistem Manajemen Data
            </div>

            <div class="menu-label">NAVIGASI</div>

            <a href="index.php" class="active">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>

            <a href="pengguna/index.php">
                <i class="bi bi-person-vcard"></i>
                Data Pengguna
            </a>

            <a href="produk/index.php">
                <i class="bi bi-bag-check"></i>
                Data Produk
            </a>

        </aside>

        <!-- KONTEN UTAMA -->
        <main class="col-md-9 col-lg-10 main-content">

            <!-- HEADER -->
            <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h3 class="fw-bold mb-1">Dashboard</h3>

                    <div class="welcome-text">
                        Selamat datang di panel pengelolaan SIMASET.
                    </div>
                </div>

                <div class="admin-label">
                    <i class="bi bi-shield-check me-1"></i>
                    Administrator
                </div>

            </div>

            <!-- STATISTIK -->
            <div class="section-title">
                Ringkasan Data
            </div>

            <div class="row g-4">

                <!-- TOTAL PENGGUNA -->
                <div class="col-md-6">

                    <div class="stat-card">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <div class="text-muted small fw-semibold">
                                    TOTAL PENGGUNA
                                </div>

                                <div class="stat-number">
                                    <?= $total_pengguna ?>
                                </div>

                                <div class="stat-description">
                                    Pengguna terdaftar dalam sistem
                                </div>
                            </div>

                            <div class="stat-icon user-icon">
                                <i class="bi bi-people-fill"></i>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- TOTAL PRODUK -->
                <div class="col-md-6">

                    <div class="stat-card">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <div class="text-muted small fw-semibold">
                                    TOTAL PRODUK
                                </div>

                                <div class="stat-number">
                                    <?= $total_produk ?>
                                </div>

                                <div class="stat-description">
                                    Produk yang tersimpan dalam sistem
                                </div>
                            </div>

                            <div class="stat-icon product-icon">
                                <i class="bi bi-box-seam-fill"></i>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- INFORMASI SISTEM -->
           

            <!-- FOOTER -->
            <footer class="text-center mt-5">
                &copy; <?= date("Y") ?> SIMASET.
                Sistem Manajemen Data.
            </footer>

        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
