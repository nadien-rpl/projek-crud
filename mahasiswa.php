
<?php
session_start();

// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");
$db = $koneksi;

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Memanggil controller
include 'config/controller.php';

// Cek login
if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Login dulu!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

// Cek hak akses
if (!isset($_SESSION['level']) ||
    ($_SESSION['level'] != 1 && $_SESSION['level'] != 3)) {
    echo "<script>
        alert('Anda tidak punya hak akses!');
        document.location.href = 'crud-modal.php';
    </script>";
    exit;
}

// Judul halaman
$title = 'Data Mahasiswa';

// Mengambil data mahasiswa
$data_mahasiswa = select(
    "SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>AdminLTE 3 | Data Mahasiswa</title>

    <!-- Google Font -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>

        /* Tampilan dasar tabel */
        #example2 {
            width: 100%;
            table-layout: fixed;
            font-size: 14px;
            margin-bottom: 0;
        }

        /* Jarak isi tabel */
        #example2 th,
        #example2 td {
            padding: 8px 7px;
            vertical-align: middle;
            overflow-wrap: break-word;
        }

        /* Judul kolom */
        #example2 th {
            text-align: center;
            vertical-align: middle;
            font-size: 13px;
            font-weight: 600;
        }

        /* Lebar kolom NO */
        #example2 th:nth-child(1),
        #example2 td:nth-child(1) {
            width: 4%;
            text-align: center;
        }

        /* Lebar kolom ID */
        #example2 th:nth-child(2),
        #example2 td:nth-child(2) {
            width: 7%;
            text-align: center;
        }

        /* Lebar kolom NAMA */
        #example2 th:nth-child(3),
        #example2 td:nth-child(3) {
            width: 12%;
        }

        /* Lebar kolom JURUSAN */
        #example2 th:nth-child(4),
        #example2 td:nth-child(4) {
            width: 12%;
        }

        /* Lebar kolom JENIS KELAMIN */
        #example2 th:nth-child(5),
        #example2 td:nth-child(5) {
            width: 10%;
        }

        /* Lebar kolom TELEPON */
        #example2 th:nth-child(6),
        #example2 td:nth-child(6) {
            width: 11%;
        }

        /* Lebar kolom ALAMAT */
        #example2 th:nth-child(7),
        #example2 td:nth-child(7) {
            width: 11%;
        }

        /* Lebar kolom FOTO */
        #example2 th:nth-child(8),
        #example2 td:nth-child(8) {
            width: 8%;
            text-align: center;
        }

        /* Lebar kolom AKSI */
        #example2 th:nth-child(9),
        #example2 td:nth-child(9) {
            width: 25%;
        }

        /* Foto mahasiswa */
        .foto-mahasiswa {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 5px;
        }

        /* Tombol aksi */
        .aksi-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: nowrap;
            gap: 4px;
        }

        .aksi-buttons .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 6px 8px;
            font-size: 12px;
            white-space: nowrap;
        }

        /* Kolom aksi rata tengah */
        .aksi-cell {
            vertical-align: middle;
        }

        /* Mengurangi jarak dalam card */
        .card-body {
            padding: 15px;
        }

        /* Tombol download */
        .btn-download {
            margin-right: 4px;
            margin-bottom: 10px;
        }

        /* Tampilan layar kecil */
        @media (max-width: 992px) {
            .aksi-buttons {
                justify-content: flex-start;
            }

            .aksi-buttons .btn {
                padding: 5px 6px;
                font-size: 11px;
            }
        }

    </style>
</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

    <!-- NAVBAR -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">

        <ul class="navbar-nav">

            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#">
                    <i class="fas fa-bars"></i>
                </a>
            </li>

            <li class="nav-item d-none d-sm-inline-block">
                <a href="index.php" class="nav-link">Home</a>
            </li>

            <li class="nav-item d-none d-sm-inline-block">
                <a href="#" class="nav-link">Contact</a>
            </li>

        </ul>

    </nav>

    <!-- SIDEBAR -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="index.php" class="brand-link">
            <span class="brand-text font-weight-light ml-2">
                CRUD PHP
            </span>
        </a>

        <div class="sidebar">

            <!-- FOTO USER -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">

                <div class="image">
                    <img src="assets/img/nadien.jpeg"
                         class="img-circle elevation-2"
                         alt="User Image">
                </div>

                <div class="info">
                    <a href="#" class="d-block">
                        Nadien febi aulia
                    </a>
                </div>

            </div>

            <!-- MENU SIDEBAR -->
            <nav class="mt-2">

                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu">

                    <li class="nav-header">DAFTAR MENU</li>

                    <li class="nav-item">
                        <a href="index.php" class="nav-link">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Data Barang</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="mahasiswa.php" class="nav-link active">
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

    <!-- CONTENT WRAPPER -->
    <div class="content-wrapper">

        <!-- HEADER HALAMAN -->
        <div class="content-header border-bottom mb-3">

            <div class="container-fluid">

                <div class="row mb-2">

                    <div class="col-sm-6">

                        <h1 class="m-0">
                            <i class="fas fa-users"></i>
                            Data Mahasiswa
                        </h1>

                    </div>

                    <div class="col-sm-6">

                        <ol class="breadcrumb float-sm-right">

                            <li class="breadcrumb-item">
                                <a href="index.php">Home</a>
                            </li>

                            <li class="breadcrumb-item active">
                                Data Mahasiswa
                            </li>

                        </ol>

                    </div>

                </div>

            </div>

        </div>

        <!-- MAIN CONTENT -->
        <section class="content">

            <div class="container-fluid">

                <div class="card">

                    <!-- CARD HEADER -->
                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="fas fa-table mr-1"></i>
                            Tabel Data Mahasiswa
                        </h3>

                    </div>

                    <!-- CARD BODY -->
                    <div class="card-body">

                        <!-- TOMBOL TAMBAH -->
                        <a href="tambah-mahasiswa.php"
                           class="btn btn-primary btn-sm btn-download">

                            <i class="fas fa-plus"></i>
                            Tambah

                        </a>

                        <!-- DOWNLOAD EXCEL -->
                        <a href="download-excel-mahasiswa.php"
                           class="btn btn-success btn-sm btn-download">

                            <i class="fas fa-file-excel"></i>
                            Download Excel

                        </a>

                        <!-- DOWNLOAD PDF -->
                        <a href="download-pdf-mahasiswa.php"
                           class="btn btn-danger btn-sm btn-download">

                            <i class="fas fa-file-pdf"></i>
                            Download PDF

                        </a>

                        <!-- TABEL RESPONSIVE -->
                        <div class="table-responsive">

                            <table id="example2"
                                   class="table table-bordered table-hover">

                                <thead class="thead-light">

                                    <tr>
                                        <th>NO</th>
                                        <th>ID</th>
                                        <th>NAMA</th>
                                        <th>JURUSAN</th>
                                        <th>JENIS KELAMIN</th>
                                        <th>TELEPON</th>
                                        <th>ALAMAT</th>
                                        <th>FOTO</th>
                                        <th>AKSI</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php $no = 1; ?>

                                    <?php foreach ($data_mahasiswa as $mahasiswa) : ?>

                                    <tr>

                                        <!-- NO -->
                                        <td>
                                            <?= $no++; ?>
                                        </td>

                                        <!-- ID -->
                                        <td>
                                            <?= htmlspecialchars($mahasiswa['id_mahasiswa']); ?>
                                        </td>

                                        <!-- NAMA -->
                                        <td>
                                            <?= htmlspecialchars($mahasiswa['nama']); ?>
                                        </td>

                                        <!-- JURUSAN -->
                                        <td>
                                            <?= htmlspecialchars($mahasiswa['prodi']); ?>
                                        </td>

                                        <!-- JENIS KELAMIN -->
                                        <td>
                                            <?= htmlspecialchars($mahasiswa['jk']); ?>
                                        </td>

                                        <!-- TELEPON -->
                                        <td>
                                            <?= htmlspecialchars($mahasiswa['telepon']); ?>
                                        </td>

                                        <!-- ALAMAT -->
                                        <td>
                                            <?= htmlspecialchars(
                                                strip_tags(
                                                    html_entity_decode(
                                                        $mahasiswa['alamat'],
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    )
                                                )
                                            ); ?>
                                        </td>

                                        <!-- FOTO -->
                                        <td class="text-center">

                                            <img
                                                src="assets/img/<?= htmlspecialchars($mahasiswa['foto']); ?>"
                                                alt="Foto Mahasiswa"
                                                class="foto-mahasiswa"
                                            >

                                        </td>

                                        <!-- AKSI -->
                                        <td class="aksi-cell">

                                            <div class="aksi-buttons">

                                                <!-- DETAIL -->
                                                <a href="detail-mahasiswa.php?id_mahasiswa=<?= urlencode($mahasiswa['id_mahasiswa']); ?>"
                                                   class="btn btn-secondary btn-sm">

                                                    <i class="fas fa-eye"></i>
                                                    Detail

                                                </a>

                                                <!-- UBAH -->
                                                <a href="ubah-mahasiswa.php?id_mahasiswa=<?= urlencode($mahasiswa['id_mahasiswa']); ?>"
                                                   class="btn btn-success btn-sm">

                                                    <i class="fas fa-edit"></i>
                                                    Ubah

                                                </a>

                                                <!-- HAPUS -->
                                                <a href="hapus-mahasiswa.php?id_mahasiswa=<?= urlencode($mahasiswa['id_mahasiswa']); ?>"
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Yakin ingin menghapus data ini?')">

                                                    <i class="fas fa-trash"></i>
                                                    Hapus

                                                </a>

                                            </div>

                                        </td>

                                    </tr>

                                    <?php endforeach; ?>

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

        <strong>
            Copyright &copy; 2026 AdminLTE 3.
        </strong>

        All rights reserved.

    </footer>

</div>

<!-- JAVASCRIPT -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>
