<?php
session_start();

// Koneksi ke database (mendukung variabel $koneksi maupun $db)
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");
$db = $koneksi; // Agar fungsi select() di controller.php tidak null

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Panggil file controller tempat fungsi select() berada
include 'config/controller.php'; 

// Membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Login dulu!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

$title = 'Detail Mahasiswa';

// Mengambil ID dari URL
$id_mahasiswa = isset($_GET['id_mahasiswa'])
    ? (int) $_GET['id_mahasiswa']
    : 0;

// Mengambil data mahasiswa
$detail = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa");

// Jika data tidak ditemukan
if (empty($detail)) {
    echo "<div class='container mt-5'>
            <div class='alert alert-danger'>
                Data mahasiswa tidak ditemukan!
            </div>
            <a href='mahasiswa.php' class='btn btn-secondary btn-sm'>
                Kembali
            </a>
          </div>";
    exit;
}

$mahasiswa = $detail[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Detail Mahasiswa</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar Atas -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="index.php" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="index.php" class="brand-link">
      <span class="brand-text font-weight-light ml-2">AdminLTE 3</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
        <div class="image">
          <i class="fas fa-user-circle fa-2x text-white ml-1"></i>
        </div>
        <div class="info">
          <a href="#" class="d-block">Admin</a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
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
            <!-- Tombol Logout dengan konfirmasi pop-up -->
            <a href="logout.php" class="nav-link" onclick="return confirm('Yakin ingin keluar?');">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <div class="content-header border-bottom mb-3">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><i class="fas fa-user-eye"></i> Detail Mahasiswa</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="mahasiswa.php">Data Mahasiswa</a></li>
              <li class="breadcrumb-item active">Detail Mahasiswa</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">

        <!-- Card Detail Mahasiswa (Tanpa header biru) -->
        <div class="card">
          <div class="card-body">
            
            <table class="table table-bordered table-striped">
              <tr>
                <td width="200"><strong>Nama</strong></td>
                <td><?= htmlspecialchars($mahasiswa['nama']); ?></td>
              </tr>
              <tr>
                <td><strong>Jurusan</strong></td>
                <td><?= htmlspecialchars($mahasiswa['prodi']); ?></td>
              </tr>
              <tr>
                <td><strong>Jenis Kelamin</strong></td>
                <td><?= htmlspecialchars($mahasiswa['jk']); ?></td>
              </tr>
              <tr>
                <td><strong>Telepon</strong></td>
                <td><?= htmlspecialchars($mahasiswa['telepon']); ?></td>
              </tr>
              <tr>
                <td><strong>Email</strong></td>
                <td><?= htmlspecialchars($mahasiswa['email'] ?? '-'); ?></td>
              </tr>
              <tr>
                <td><strong>Alamat</strong></td>
                <td><?= htmlspecialchars($mahasiswa['alamat']); ?></td>
              </tr>
              <tr>
                <td><strong>Foto</strong></td>
                <td>
                    <a href="assets/img/<?= rawurlencode($mahasiswa['foto']); ?>" target="_blank">
                        <img src="assets/img/<?= htmlspecialchars($mahasiswa['foto']); ?>"
                             width="150"
                             class="rounded shadow-sm"
                             alt="Foto Mahasiswa">
                    </a>
                </td>
              </tr>
            </table>

            <div class="mt-3">
                <a href="mahasiswa.php" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

          </div>
        </div>

      </div>
    </section>
  </div>

  <footer class="main-footer">
    <strong>Copyright &copy; 2026 AdminLTE 3.</strong> All rights reserved.
  </footer>
</div>

<!-- REQUIRED SCRIPTS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>