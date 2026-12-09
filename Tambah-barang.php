
<?php
session_start();

// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Cek login
if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Login dulu!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

$title = 'Tambah Barang';

// Proses tambah barang
if (isset($_POST['tambah'])) {

    $nama    = trim($_POST['nama']);
    $jumlah  = (int) $_POST['jumlah'];
    $harga   = (int) $_POST['harga'];
    $barcode = trim($_POST['barcode']);

    // Query tambah barang
    $query = "INSERT INTO `data barang`
              (nama, jumlah, harga, barcode)
              VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "siis",
        $nama,
        $jumlah,
        $harga,
        $barcode
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
            alert('Barang berhasil ditambahkan!');
            document.location.href = 'index.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Barang gagal ditambahkan!');
        </script>";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tambah Barang</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php" class="nav-link">Home</a>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="index.php" class="brand-link">
            <span class="brand-text font-weight-light ml-3">
                AdminLTE 3
            </span>
        </a>

        <div class="sidebar">

            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-white"></i>
                </div>
                <div class="info">
                    <a href="#" class="d-block">Admin</a>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column">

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
                        <a href="logout.php" class="nav-link"
                           onclick="return confirm('Yakin ingin keluar?');">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content -->
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <h1>
                    <i class="fas fa-plus-circle"></i>
                    Tambah Barang
                </h1>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div class="card card-primary">

                    <div class="card-header">
                        <h3 class="card-title">
                            Form Tambah Barang
                        </h3>
                    </div>

                    <form method="POST">

                        <div class="card-body">

                            <!-- Nama Barang -->
                            <div class="form-group">
                                <label>Nama Barang</label>
                                <input
                                    type="text"
                                    name="nama"
                                    class="form-control"
                                    placeholder="Masukkan nama barang"
                                    maxlength="50"
                                    required>
                            </div>

                            <!-- Jumlah -->
                            <div class="form-group">
                                <label>Jumlah Barang</label>
                                <input
                                    type="number"
                                    name="jumlah"
                                    class="form-control"
                                    placeholder="Masukkan jumlah barang"
                                    min="0"
                                    required>
                            </div>

                            <!-- Harga -->
                            <div class="form-group">
                                <label>Harga Barang</label>
                                <input
                                    type="number"
                                    name="harga"
                                    class="form-control"
                                    placeholder="Masukkan harga barang"
                                    min="0"
                                    required>
                            </div>

                            <!-- Barcode -->
                            <div class="form-group">
                                <label>Barcode</label>
                                <input
                                    type="text"
                                    name="barcode"
                                    class="form-control"
                                    placeholder="Masukkan barcode"
                                    maxlength="15"
                                    required>
                            </div>

                        </div>

                        <!-- Tombol -->
                        <div class="card-footer">

                            <button
                                type="submit"
                                name="tambah"
                                class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Simpan Barang
                            </button>

                            <a href="index.php"
                               class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i>
                                Kembali
                            </a>

                        </div>

                    </form>
                </div>

            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <strong>Copyright &copy; 2026 AdminLTE 3.</strong>
        All rights reserved.
    </footer>

</div>

<!-- Script -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>