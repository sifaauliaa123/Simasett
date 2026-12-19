<?php
require_once "config/koneksi.php";

mysqli_begin_transaction($conn);

$hasil = [];

try {

    // 1. TEST CREATE
    $stmt = mysqli_prepare($conn,
        "INSERT INTO produk (nama_produk, harga, stok)
         VALUES (?, ?, ?)"
    );

    $nama = "UJI_KINERJA_SIMASET";
    $harga = 1000;
    $stok = 1;

    mysqli_stmt_bind_param($stmt, "sii", $nama, $harga, $stok);

    $mulai = hrtime(true);
    mysqli_stmt_execute($stmt);
    $waktu = (hrtime(true) - $mulai) / 1000000;

    $id = mysqli_insert_id($conn);

    $hasil[] = ["Create", $waktu];
    mysqli_stmt_close($stmt);


    // 2. TEST READ
    $stmt = mysqli_prepare($conn,
        "SELECT id_produk, nama_produk, harga, stok
         FROM produk WHERE id_produk = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    $mulai = hrtime(true);
    mysqli_stmt_execute($stmt);
    $waktu = (hrtime(true) - $mulai) / 1000000;

    mysqli_stmt_bind_result($stmt, $id_data, $nama_data, $harga_data, $stok_data);
    mysqli_stmt_fetch($stmt);

    $hasil[] = ["Read", $waktu];
    mysqli_stmt_close($stmt);


    // 3. TEST UPDATE
    $stmt = mysqli_prepare($conn,
        "UPDATE produk SET harga = ?, stok = ?
         WHERE id_produk = ?"
    );

    $harga = 2000;
    $stok = 5;

    mysqli_stmt_bind_param($stmt, "iii", $harga, $stok, $id);

    $mulai = hrtime(true);
    mysqli_stmt_execute($stmt);
    $waktu = (hrtime(true) - $mulai) / 1000000;

    $hasil[] = ["Update", $waktu];
    mysqli_stmt_close($stmt);


    // 4. TEST DELETE
    $stmt = mysqli_prepare($conn,
        "DELETE FROM produk WHERE id_produk = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    $mulai = hrtime(true);
    mysqli_stmt_execute($stmt);
    $waktu = (hrtime(true) - $mulai) / 1000000;

    $hasil[] = ["Delete", $waktu];
    mysqli_stmt_close($stmt);


    // Membatalkan seluruh perubahan data pengujian
    mysqli_rollback($conn);

} catch (Throwable $e) {

    mysqli_rollback($conn);
    die("Pengujian gagal: " . htmlspecialchars($e->getMessage()));

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengujian Kinerja SIMASET</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h3 class="fw-bold">Pengujian Kinerja SIMASET</h3>

            <p class="text-muted">
                Hasil pengukuran waktu eksekusi query CRUD.
            </p>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Operasi CRUD</th>
                            <th>Waktu Eksekusi</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($hasil as $no => $item): ?>
                        <tr>
                            <td><?= $no + 1 ?></td>
                            <td><?= $item[0] ?></td>
                            <td><?= number_format($item[1], 4) ?> ms</td>
                            <td>
                                <?php if ($item[1] < 1000): ?>
                                    <span class="badge bg-success">Lulus</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Gagal</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

            <div class="alert alert-info mb-0">
                Batas waktu eksekusi setiap query:
                <strong>Kurang dari 1 detik (1000 ms).</strong>
                Data pengujian telah dibatalkan menggunakan Rollback.
            </div>

        </div>
    </div>

</div>

</body>
</html>
