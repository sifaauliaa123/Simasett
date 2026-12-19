<?php
session_start();
require_once "../config/koneksi.php";

// Mengambil seluruh data produk
$stmt = mysqli_prepare($conn,
    "SELECT id_produk, nama_produk, harga, stok
     FROM produk ORDER BY id_produk DESC"
);

mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $id, $nama, $harga, $stok);

$produk = [];

while (mysqli_stmt_fetch($stmt)) {
    $produk[] = [
        'id' => $id,
        'nama' => $nama,
        'harga' => $harga,
        'stok' => $stok
    ];
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Produk - SIMASET</title>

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
            padding: 30px 0 65px;
        }

        .page-header h3 {
            font-weight: 800;
        }

        .page-header p {
            color: #ccfbf1;
            margin-bottom: 0;
        }

        .header-link {
            color: #ccfbf1;
            text-decoration: none;
            font-size: 14px;
        }

        .header-link:hover {
            color: white;
        }

        .content-wrapper {
            margin-top: -35px;
            position: relative;
            padding-bottom: 30px;
        }

        .summary-card {
            background: white;
            border: none;
            border-radius: 14px;
            padding: 20px 24px;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.05);
            margin-bottom: 22px;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffedd5;
            color: #ea580c;
            font-size: 22px;
            border-radius: 12px;
        }

        .summary-number {
            font-size: 26px;
            font-weight: 800;
            color: #ea580c;
        }

        .table-card {
            background: white;
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .table-card-header {
            padding: 22px 25px;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-card-body {
            padding: 24px;
        }

        .table thead th {
            background: #e6fffb;
            color: #115e59;
            font-size: 13px;
            font-weight: 700;
            padding: 15px;
            border-bottom: 1px solid #ccfbf1;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 15px;
            color: #475569;
            font-size: 14px;
        }

        .table tbody tr:hover td {
            background: #f0fdfa;
        }

        .product-name {
            color: #0f172a;
            font-weight: 600;
        }

        .price-text {
            color: #0f766e;
            font-weight: 700;
            white-space: nowrap;
        }

        .stock-badge {
            display: inline-block;
            background: #ccfbf1;
            color: #0f766e;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-add {
            background: #0f766e;
            color: white;
            border-radius: 9px;
            padding: 10px 16px;
            font-weight: 600;
            border: none;
        }

        .btn-add:hover {
            background: #115e59;
            color: white;
        }

        .btn-edit {
            background: #fef3c7;
            color: #92400e;
            border: none;
        }

        .btn-edit:hover {
            background: #fde68a;
            color: #78350f;
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
            border: none;
        }

        .btn-delete:hover {
            background: #fecaca;
            color: #991b1b;
        }

        .btn-edit,
        .btn-delete {
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            padding: 7px 10px;
        }

        .empty-state {
            padding: 45px 15px !important;
            color: #94a3b8 !important;
        }

        .empty-state i {
            font-size: 35px;
            display: block;
            margin-bottom: 10px;
        }

        .page-footer {
            color: #94a3b8;
            font-size: 13px;
        }

        @media (max-width: 576px) {
            .page-header {
                padding: 24px 0 55px;
            }

            .table-card-header,
            .table-card-body {
                padding: 17px;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions a {
                flex: 1;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header class="page-header">
    <div class="container">

        <a href="../index.php" class="header-link">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Dashboard
        </a>

        <div class="mt-4">
            <h3>
                <i class="bi bi-box-seam-fill me-2"></i>
                Data Produk
            </h3>

            <p>
                Kelola informasi produk dan jumlah stok SIMASET.
            </p>
        </div>

    </div>
</header>

<!-- KONTEN -->
<div class="container content-wrapper">

    <!-- RINGKASAN -->
    <div class="summary-card">

        <div class="d-flex align-items-center justify-content-between">

            <div>
                <div class="text-muted small fw-semibold mb-1">
                    TOTAL PRODUK
                </div>

                <div class="summary-number">
                    <?= count($produk) ?>
                    <span class="fs-6 fw-normal text-muted">Produk</span>
                </div>
            </div>

            <div class="summary-icon">
                <i class="bi bi-box-seam-fill"></i>
            </div>

        </div>

    </div>

    <!-- TABEL PRODUK -->
    <div class="table-card">

        <div class="table-card-header">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h5 class="fw-bold mb-1">
                        Daftar Produk
                    </h5>

                    <small class="text-muted">
                        Informasi produk yang tersimpan dalam sistem.
                    </small>
                </div>

                <div class="d-flex gap-2 header-actions">

                    <a href="../index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-house me-1"></i>
                        Dashboard
                    </a>

                    <a href="tambah.php" class="btn btn-add">
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Produk
                    </a>

                </div>

            </div>

        </div>

        <div class="table-card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th width="65">No.</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th width="175" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($produk) > 0): ?>

                            <?php foreach ($produk as $no => $item): ?>

                                <tr>

                                    <td>
                                        <?= $no + 1 ?>
                                    </td>

                                    <td>
                                        <span class="product-name">
                                            <?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price-text">
                                            Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="stock-badge">
                                            <?= $item['stok'] ?> Unit
                                        </span>
                                    </td>

                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-2">

                                            <a href="edit.php?id=<?= $item['id'] ?>"
                                               class="btn btn-edit">
                                                <i class="bi bi-pencil-square"></i>
                                                Edit
                                            </a>

                                            <form action="hapus.php"
                                                  method="POST"
                                                  class="form-hapus">

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= $item['id'] ?>"
                                                >

                                                <button type="submit" class="btn btn-delete">
                                                    <i class="bi bi-trash3"></i>
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="text-center empty-state">
                                    <i class="bi bi-inbox"></i>
                                    Belum ada data produk.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">

                <small class="text-muted">
                    Menampilkan <?= count($produk) ?> data produk.
                </small>

                <small class="text-muted">
                    SIMASET
                </small>

            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <footer class="page-footer text-center mt-4">
        &copy; <?= date("Y") ?> SIMASET. Sistem Manajemen Data.
    </footer>

</div>

<script>
// Notifikasi dari proses CRUD
<?php if (isset($_SESSION['pesan'])): ?>
Swal.fire({
    icon: <?= json_encode($_SESSION['tipe'] ?? 'success') ?>,
    title: <?= json_encode($_SESSION['pesan']) ?>,
    confirmButtonColor: '#0f766e'
});
<?php
unset($_SESSION['pesan'], $_SESSION['tipe']);
endif;
?>

// Konfirmasi penghapusan produk
document.querySelectorAll('.form-hapus').forEach(form => {

    form.addEventListener('submit', function(e) {

        e.preventDefault();

        Swal.fire({
            title: 'Hapus produk?',
            text: 'Data produk yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(result => {

            if (result.isConfirmed) {
                form.submit();
            }

        });

    });

});
</script>

</body>
</html>
