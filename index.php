
<?php
session_start();

// ==========================================
// 1. CEK LOGIN
// ==========================================
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// ==========================================
// 2. KONEKSI DATABASE
// ==========================================
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$title = 'Daftar Barang';

// ==========================================
// 3. PROSES FILTER TANGGAL
// ==========================================
$query_tampil = false;
$pesan_error = '';

if (isset($_POST['filter'])) {

    $tgl_awal = $_POST['tgl_awal'] ?? '';
    $tgl_akhir = $_POST['tgl_akhir'] ?? '';

    // Validasi format tanggal
    $format_awal = DateTime::createFromFormat('Y-m-d', $tgl_awal);
    $format_akhir = DateTime::createFromFormat('Y-m-d', $tgl_akhir);

    if (
        !$format_awal ||
        !$format_akhir ||
        $format_awal->format('Y-m-d') !== $tgl_awal ||
        $format_akhir->format('Y-m-d') !== $tgl_akhir
    ) {
        $pesan_error = "Tanggal yang dimasukkan tidak valid.";
    } elseif ($tgl_awal > $tgl_akhir) {
        $pesan_error = "Tanggal awal tidak boleh melebihi tanggal akhir.";
    } else {

        $sql = "SELECT * FROM `data barang`
                WHERE tanggal BETWEEN ? AND ?
                ORDER BY id_barang DESC";

        $stmt = mysqli_prepare($koneksi, $sql);

        $awal = $tgl_awal . " 00:00:00";
        $akhir = $tgl_akhir . " 23:59:59";

        mysqli_stmt_bind_param($stmt, "ss", $awal, $akhir);
        mysqli_stmt_execute($stmt);

        $query_tampil = mysqli_stmt_get_result($stmt);
    }

} else {

    $query_tampil = mysqli_query(
        $koneksi,
        "SELECT * FROM `data barang` ORDER BY id_barang DESC"
    );
}

if (!$query_tampil && $pesan_error === '') {
    die("Gagal mengambil data barang: " . mysqli_error($koneksi));
}

// ==========================================
// 4. MENGHITUNG STATISTIK BARANG
// ==========================================
$q_statistik = mysqli_query(
    $koneksi,
    "SELECT
        COUNT(*) AS total_barang,
        COALESCE(SUM(jumlah), 0) AS total_stok,
        COALESCE(SUM(harga), 0) AS total_harga
     FROM `data barang`"
);

if (!$q_statistik) {
    die("Gagal mengambil statistik: " . mysqli_error($koneksi));
}

$statistik = mysqli_fetch_assoc($q_statistik);

$total_barang = $statistik['total_barang'];
$total_stok = $statistik['total_stok'];
$total_harga = $statistik['total_harga'];

// ==========================================
// 5. NAMA PENGGUNA
// ==========================================
$nama_user = $_SESSION['nama'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>AdminLTE 3 | Data Barang</title>

    <!-- Google Font -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        .barcode-item {
            max-width: 150px;
        }

        .table td {
            vertical-align: middle;
        }

        .user-panel .image img {
            width: 35px;
            height: 35px;
            object-fit: cover;
        }

        .small-box h3 {
            font-size: 25px;
            overflow-wrap: anywhere;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- NAVBAR -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>

            <li class="nav-item d-none d-sm-inline-block">
                <a href="index.php" class="nav-link">Home</a>
            </li>
        </ul>
    </nav>

    <!-- SIDEBAR -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="index.php" class="brand-link text-center">
            <span class="brand-text font-weight-bold">CRUD PHP</span>
        </a>

        <div class="sidebar">

            <!-- PROFIL PENGGUNA -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">

                <div class="image">
                    <img src="assets/img/nadin.jpeg"
                         class="img-circle elevation-2"
                         alt="Foto Pengguna">
                </div>

                <div class="info">
                    <a href="#" class="d-block"></a>
                        <?= htmlspecialchars($nama_user, ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </div>

            </div>

            <!-- MENU -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu">

                    <li class="nav-header">DAFTAR MENU</li>

                    <li class="nav-item">
                        <a href="index.php" class="nav-link active">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Data Barang</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="mahasiswa.php" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Data Mahasiswa</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="crud-modal.php" class="nav-link">
                            <i class="nav-icon fas fa-user-cog"></i>
                            <p>Data Akun</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="logout.php"
                           class="nav-link"
                           onclick="return confirm('Yakin ingin keluar?');">

                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- CONTENT -->
    <div class="content-wrapper">

        <!-- JUDUL HALAMAN -->
        <div class="content-header border-bottom mb-3">
            <div class="container-fluid">
                <div class="row mb-2">

                    <div class="col-sm-6">
                        <h1 class="m-0">
                            <i class="fas fa-list"></i> Data Barang
                        </h1>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="index.php">Home</a>
                            </li>
                            <li class="breadcrumb-item active">
                                Data Barang
                            </li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>

        <!-- ISI HALAMAN -->
        <section class="content">
            <div class="container-fluid">

                <!-- PESAN ERROR FILTER -->
                <?php if ($pesan_error !== '') : ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($pesan_error, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <!-- STATISTIK -->
                <div class="row">

                    <!-- TOTAL BARANG -->
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3><?= number_format($total_barang, 0, ',', '.'); ?></h3>
                                <p>Total Jenis Barang</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-box"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                Informasi <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- TOTAL STOK -->
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3><?= number_format($total_stok, 0, ',', '.'); ?></h3>
                                <p>Total Stok Barang</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-cubes"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                Informasi <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- TOTAL BARCODE -->
<?php
$query_barcode = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total
    FROM `data barang`
    WHERE barcode IS NOT NULL AND barcode != ''
");

$hasil_barcode = mysqli_fetch_assoc($query_barcode);
$total_barcode = (int) $hasil_barcode['total'];
?>

<div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
        <div class="inner">
            <h3><?= $total_barcode; ?></h3>
            <p>Total Barcode</p>
        </div>

        <div class="icon">
            <i class="fas fa-barcode"></i>
        </div>

        <a href="#" class="small-box-footer">
            Informasi <i class="fas fa-arrow-circle-right"></i>
        </a>
    </div>
</div>

                    <!-- TOTAL DATA -->
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3><?= number_format($total_barang, 0, ',', '.'); ?></h3>
                                <p>Data Tercatat</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                Informasi <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- TABEL BARANG -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-table mr-1"></i>
                            Tabel Data Barang
                        </h3>
                    </div>

                    <div class="card-body">

                        <!-- TOMBOL AKSI -->
                        <a href="tambah-barang.php"
                           class="btn btn-primary btn-sm mb-3">

                            <i class="fas fa-plus"></i>
                            Tambah Barang
                        </a>

                        <button type="button"
                                class="btn btn-success btn-sm mb-3 ml-1"
                                data-toggle="modal"
                                data-target="#modalFilter">

                            <i class="fas fa-search"></i>
                            Filter Data
                        </button>

                        <?php if (isset($_POST['filter']) && $pesan_error === '') : ?>
                            <a href="index.php" class="btn btn-secondary btn-sm mb-3 ml-1">
                                <i class="fas fa-sync-alt"></i>
                                Reset Filter
                            </a>
                        <?php endif; ?>

                        <!-- TABEL -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped">

                                <thead class="bg-white text-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Jumlah</th>
                                        <th>Harga</th>
                                        <th>Barcode</th>
                                        <th>Tanggal</th>
                                        <th style="min-width: 150px;">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php
                                    $no = 1;

                                    if (mysqli_num_rows($query_tampil) > 0) :

                                        while ($data = mysqli_fetch_assoc($query_tampil)) :
                                    ?>

                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8'); ?>
                                            </td>

                                            <td>
                                                <?= number_format((int)$data['jumlah'], 0, ',', '.'); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format((float)$data['harga'], 0, ',', '.'); ?>
                                            </td>

                                            <!-- BARCODE -->
                                            <td class="text-center">

                                                <?php if (!empty($data['barcode'])) : ?>

                                                    <svg class="barcode-item"
                                                         data-value="<?= htmlspecialchars($data['barcode'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    </svg>

                                                    <div class="small font-weight-bold text-dark">
                                                        <?= htmlspecialchars($data['barcode'], ENT_QUOTES, 'UTF-8'); ?>
                                                    </div>

                                                <?php else : ?>

                                                    <span class="text-danger">
                                                        Barcode belum tersedia
                                                    </span>

                                                <?php endif; ?>

                                            </td>

                                            <td>
                                                <?= htmlspecialchars($data['tanggal'], ENT_QUOTES, 'UTF-8'); ?>
                                            </td>

                                            <!-- TOMBOL UBAH DAN HAPUS -->
                                            <td>

                                                <a href="ubah-barang.php?id_barang=<?= (int)$data['id_barang']; ?>"
                                                   class="btn btn-success btn-sm mb-1">

                                                    <i class="fas fa-edit"></i>
                                                    Ubah
                                                </a>

                                                <a href="hapus-barang.php?id_barang=<?= (int)$data['id_barang']; ?>"
                                                   class="btn btn-danger btn-sm mb-1"
                                                   onclick="return confirm('Yakin ingin menghapus data barang ini?');">

                                                    <i class="fas fa-trash"></i>
                                                    Hapus
                                                </a>

                                            </td>
                                        </tr>

                                    <?php
                                        endwhile;

                                    else :
                                    ?>

                                        <tr>
                                            <td colspan="7" class="text-center text-muted">
                                                <i class="fas fa-info-circle"></i>
                                                Data barang belum tersedia.
                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </section>
    </div>

    <!-- FOOTER -->
    <footer class="main-footer">
        <strong>Copyright &copy; 2026 CRUD PHP.</strong>
        All rights reserved.
    </footer>

</div>

<!-- MODAL FILTER -->
<div class="modal fade"
     id="modalFilter"
     tabindex="-1"
     role="dialog"
     aria-labelledby="judulFilter"
     aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header bg-success">
                <h5 class="modal-title" id="judulFilter">
                    <i class="fas fa-search"></i>
                    Filter Data Barang
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">

                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="index.php" method="post">

                <div class="modal-body">

                    <div class="form-group">
                        <label for="tgl_awal">Tanggal Awal</label>

                        <input type="date"
                               name="tgl_awal"
                               id="tgl_awal"
                               class="form-control"
                               required
                               value="<?= htmlspecialchars($_POST['tgl_awal'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="tgl_akhir">Tanggal Akhir</label>

                        <input type="date"
                               name="tgl_akhir"
                               id="tgl_akhir"
                               class="form-control"
                               required
                               value="<?= htmlspecialchars($_POST['tgl_akhir'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary btn-sm"
                            data-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-success btn-sm"
                            name="filter">
                        <i class="fas fa-search"></i>
                        Terapkan Filter
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<!-- JAVASCRIPT -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- JS BARCODE -->
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".barcode-item").forEach(function (barcode) {

        const nilai = barcode.getAttribute("data-value");

        if (nilai) {
            try {
                JsBarcode(barcode, nilai, {
                    format: "CODE128",
                    width: 1.5,
                    height: 38,
                    displayValue: false,
                    margin: 2
                });
            } catch (error) {
                barcode.outerHTML = '<span class="text-danger">Barcode tidak valid</span>';
            }
        }

    });

});
</script>

</body>
</html>