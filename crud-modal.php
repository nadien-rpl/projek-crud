
<?php

session_start();

// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$db = $koneksi;

// Periksa login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    echo "<script>
        alert('Login terlebih dahulu!');
        window.location.href = 'login.php';
    </script>";
    exit;
}

$title = 'Daftar Akun';

$id_login = (int) ($_SESSION['id_akun'] ?? 0);
$level_login = (string) ($_SESSION['level'] ?? '');

// Pastikan ID login tersedia
if ($id_login <= 0) {
    die("Session ID akun tidak ditemukan. Silakan login kembali.");
}

// ==================================
// PROSES HAPUS AKUN
// ==================================

if (isset($_GET['hapus'])) {

    if ($level_login !== '1') {
        echo "<script>
            alert('Akses ditolak!');
            window.location.href = 'crud-modal.php';
        </script>";
        exit;
    }

    $id_hapus = (int) $_GET['hapus'];

    // Mencegah admin menghapus akunnya sendiri
    if ($id_hapus === $id_login) {
        echo "<script>
            alert('Anda tidak dapat menghapus akun sendiri!');
            window.location.href = 'crud-modal.php';
        </script>";
        exit;
    }

    $stmt = mysqli_prepare(
        $db,
        "DELETE FROM akunn WHERE id_akun = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id_hapus);

    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);

        echo "<script>
            alert('Akun berhasil dihapus!');
            window.location.href = 'crud-modal.php';
        </script>";
        exit;

    } else {

        echo "Gagal menghapus akun: " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        exit;
    }
}

// ==================================
// PROSES TAMBAH AKUN
// ==================================

if (isset($_POST['tambah'])) {

    if ($level_login !== '1') {
        die("Anda tidak memiliki hak akses!");
    }

    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );
    $level = (string) $_POST['level'];

    // Memeriksa username agar tidak sama
    $cek = mysqli_prepare(
        $db,
        "SELECT id_akun FROM akunn WHERE username = ?"
    );

    mysqli_stmt_bind_param($cek, "s", $username);
    mysqli_stmt_execute($cek);

    $hasil_cek = mysqli_stmt_get_result($cek);

    if (mysqli_num_rows($hasil_cek) > 0) {
        mysqli_stmt_close($cek);

        echo "<script>
            alert('Username sudah digunakan!');
            window.location.href = 'crud-modal.php';
        </script>";
        exit;
    }

    mysqli_stmt_close($cek);

    // Menambahkan akun
    $query = "INSERT INTO akunn
              (nama, username, Email, password, level)
              VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nama,
        $username,
        $email,
        $password,
        $level
    );

    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);

        echo "<script>
            alert('Data akun berhasil ditambahkan!');
            window.location.href = 'crud-modal.php';
        </script>";
        exit;

    } else {

        echo "Gagal menambahkan akun: " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        exit;
    }
}

// ==================================
// PROSES UBAH AKUN
// ==================================

if (isset($_POST['ubah'])) {

    $id_akun = (int) $_POST['id_akun'];

    // Admin boleh mengubah semua akun.
    // Pengguna biasa hanya boleh mengubah akunnya sendiri.
    if ($level_login !== '1' && $id_akun !== $id_login) {
        die("Anda tidak memiliki hak akses!");
    }

    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    // Level hanya boleh diubah oleh admin
    if ($level_login === '1') {
        $level = (string) $_POST['level'];
    } else {
        $level = $level_login;
    }

    // Cek username agar tidak digunakan akun lain
    $cek = mysqli_prepare(
        $db,
        "SELECT id_akun FROM akunn
         WHERE username = ? AND id_akun != ?"
    );

    mysqli_stmt_bind_param(
        $cek,
        "si",
        $username,
        $id_akun
    );

    mysqli_stmt_execute($cek);

    $hasil_cek = mysqli_stmt_get_result($cek);

    if (mysqli_num_rows($hasil_cek) > 0) {
        mysqli_stmt_close($cek);

        echo "<script>
            alert('Username sudah digunakan akun lain!');
            window.location.href = 'crud-modal.php';
        </script>";
        exit;
    }

    mysqli_stmt_close($cek);

    // Jika password diisi, password ikut diubah
    if (!empty($_POST['password'])) {

        $password = password_hash(
            $_POST['password'],
            PASSWORD_DEFAULT
        );

        $query = "UPDATE akunn
                  SET nama = ?, username = ?, Email = ?,
                      password = ?, level = ?
                  WHERE id_akun = ?";

        $stmt = mysqli_prepare($db, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "sssssi",
            $nama,
            $username,
            $email,
            $password,
            $level,
            $id_akun
        );

    } else {

        // Jika password kosong, password lama tetap digunakan
        $query = "UPDATE akunn
                  SET nama = ?, username = ?, Email = ?,
                      level = ?
                  WHERE id_akun = ?";

        $stmt = mysqli_prepare($db, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssi",
            $nama,
            $username,
            $email,
            $level,
            $id_akun
        );
    }

    if (mysqli_stmt_execute($stmt)) {

        // Perbarui session jika akun sendiri diubah
        if ($id_akun === $id_login) {

            $_SESSION['nama'] = $nama;
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['level'] = $level;
        }

        mysqli_stmt_close($stmt);

        echo "<script>
            alert('Data akun berhasil diubah!');
            window.location.href = 'crud-modal.php';
        </script>";
        exit;

    } else {

        echo "Gagal mengubah akun: " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        exit;
    }
}

// ==================================
// AMBIL DATA AKUN
// ==================================

$data_akun = [];

$query = mysqli_query(
    $db,
    "SELECT * FROM akunn ORDER BY id_akun DESC"
);

if (!$query) {
    die("Gagal mengambil data akun: " . mysqli_error($db));
}

while ($row = mysqli_fetch_assoc($query)) {
    $data_akun[] = $row;
}

// ==================================
// AMBIL DATA AKUN YANG LOGIN
// ==================================

$data_bylogin = [];

$stmt = mysqli_prepare(
    $db,
    "SELECT * FROM akunn WHERE id_akun = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_login);
mysqli_stmt_execute($stmt);

$result_login = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($result_login)) {
    $data_bylogin[] = $row;
}

mysqli_stmt_close($stmt);

// Admin melihat semua akun.
// Pengguna biasa hanya melihat akunnya sendiri.
$data_tampil = ($level_login === '1')
    ? $data_akun
    : $data_bylogin;

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Data Akun</title>

    <!-- Google Font -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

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
                <a href="index2.php" class="nav-link">Home</a>
            </li>

        </ul>

    </nav>

    <!-- SIDEBAR -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="index2.php" class="brand-link">
            <span class="brand-text font-weight-light ml-2">
                CRUD PHP
            </span>
        </a>

        <div class="sidebar">

            <div class="user-panel mt-3 pb-3 mb-3 d-flex">

                <div class="image">
                    <img src="assets/img/nadien.jpeg"
                         class="img-circle elevation-2"
                         alt="User Image">
                </div>

                <div class="info">
                    <a href="#" class="d-block">
                        <?= htmlspecialchars($_SESSION['nama'] ?? 'Pengguna'); ?>
                    </a>
                </div>

            </div>

            <nav class="mt-2">

                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview" role="menu">

                    <li class="nav-header">DAFTAR MENU</li>

                    <li class="nav-item">
                        <a href="index.php" class="nav-link">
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
                        <a href="crud-modal.php" class="nav-link active">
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

    <!-- CONTENT -->
    <div class="content-wrapper">

        <div class="content-header border-bottom mb-3">

            <div class="container-fluid">

                <div class="row mb-2">

                    <div class="col-sm-6">

                        <h1 class="m-0">
                            <i class="fas fa-user-cog"></i>
                            Data Akun
                        </h1>

                    </div>

                    <div class="col-sm-6">

                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="index2.php">Home</a>
                            </li>
                            <li class="breadcrumb-item active">
                                Data Akun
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

                    <div class="card-header bg-white">

                        <h3 class="card-title font-weight-bold">
                            Tabel Data Akun
                        </h3>

                    </div>

                    <div class="card-body">

                        <!-- BUTTON TAMBAH -->
                        <?php if ($level_login === '1') : ?>

                            <button type="button"
                                class="btn btn-primary btn-sm mb-3"
                                data-toggle="modal"
                                data-target="#ModalTambah">

                                <i class="fas fa-plus"></i>
                                Tambah Akun

                            </button>

                        <?php endif; ?>

                        <!-- TABEL AKUN -->
                        <div class="table-responsive">

                            <table class="table table-bordered table-hover">

                                <thead class="text-center">

                                    <tr>
                                        <th>NO</th>
                                        <th>NAMA</th>
                                        <th>USERNAME</th>
                                        <th>EMAIL</th>
                                        <th>PASSWORD</th>
                                        <th>LEVEL</th>
                                        <th>AKSI</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php $no = 1; ?>

                                    <?php foreach ($data_tampil as $akun) : ?>

                                        <tr>

                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= htmlspecialchars($akun['nama']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($akun['username']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($akun['Email']); ?>
                                            </td>

                                            <td>
                                                ********
                                            </td>

                                            <td>

                                                <?php
                                                if ($akun['level'] == '1') {
                                                    echo 'Admin';
                                                } elseif ($akun['level'] == '2') {
                                                    echo 'Operator Barang';
                                                } else {
                                                    echo 'Operator Mahasiswa';
                                                }
                                                ?>

                                            </td>

                                            <td class="text-center">

                                                <button type="button"
                                                    class="btn btn-success btn-sm mb-1"
                                                    data-toggle="modal"
                                                    data-target="#modalUbah<?= $akun['id_akun']; ?>">

                                                    <i class="fas fa-edit"></i>
                                                    Ubah

                                                </button>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                    <?php if (empty($data_tampil)) : ?>

                                        <tr>
                                            <td colspan="7" class="text-center">
                                                Belum ada data akun.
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

        <strong>Copyright &copy; 2026 Aplikasi Penjualan Toko.</strong>

        All rights reserved.

    </footer>

</div>

<!-- ================================== -->
<!-- MODAL TAMBAH AKUN -->
<!-- ================================== -->

<?php if ($level_login === '1') : ?>

<div class="modal fade" id="ModalTambah">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-user-plus"></i>
                    Tambah Akun
                </h5>

                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>

            </div>

            <form method="POST">

                <div class="modal-body">

                    <div class="form-group">

                        <label>Nama</label>

                        <input type="text"
                            name="nama"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Username</label>

                        <input type="text"
                            name="username"
                            class="form-control"
                            maxlength="50"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Email</label>

                        <input type="email"
                            name="email"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Password</label>

                        <input type="password"
                            name="password"
                            class="form-control"
                            minlength="6"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Level</label>

                        <select name="level" class="form-control" required>

                            <option value="">-- Pilih Level --</option>

                            <option value="1">Admin</option>

                            <option value="2">Operator Barang</option>

                            <option value="3">Operator Mahasiswa</option>

                        </select>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-secondary btn-sm"
                        data-dismiss="modal">

                        Kembali

                    </button>

                    <button type="submit"
                        name="tambah"
                        class="btn btn-primary btn-sm">

                        Tambah

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php endif; ?>

<!-- ================================== -->
<!-- MODAL UBAH AKUN -->
<!-- ================================== -->

<?php foreach ($data_tampil as $akun) : ?>

<div class="modal fade" id="modalUbah<?= $akun['id_akun']; ?>">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-user-edit"></i>
                    Ubah Akun
                </h5>

                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>

            </div>

            <form method="POST">

                <div class="modal-body">

                    <input type="hidden"
                        name="id_akun"
                        value="<?= $akun['id_akun']; ?>">

                    <div class="form-group">

                        <label>Nama</label>

                        <input type="text"
                            name="nama"
                            class="form-control"
                            value="<?= htmlspecialchars($akun['nama']); ?>"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Username</label>

                        <input type="text"
                            name="username"
                            class="form-control"
                            maxlength="50"
                            value="<?= htmlspecialchars($akun['username']); ?>"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Email</label>

                        <input type="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars($akun['Email']); ?>"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Password Baru</label>

                        <input type="password"
                            name="password"
                            class="form-control"
                            minlength="6">

                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti password.
                        </small>

                    </div>

                    <?php if ($level_login === '1') : ?>

                        <div class="form-group">

                            <label>Level</label>

                            <select name="level" class="form-control" required>

                                <option value="1"
                                    <?= $akun['level'] == '1' ? 'selected' : ''; ?>>
                                    Admin
                                </option>

                                <option value="2"
                                    <?= $akun['level'] == '2' ? 'selected' : ''; ?>>
                                    Operator Barang
                                </option>

                                <option value="3"
                                    <?= $akun['level'] == '3' ? 'selected' : ''; ?>>
                                    Operator Mahasiswa
                                </option>

                            </select>

                        </div>

                    <?php else : ?>

                        <input type="hidden"
                            name="level"
                            value="<?= htmlspecialchars($akun['level']); ?>">

                    <?php endif; ?>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-secondary btn-sm"
                        data-dismiss="modal">

                        Kembali

                    </button>

                    <button type="submit"
                        name="ubah"
                        class="btn btn-success btn-sm">

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php endforeach; ?>

<!-- ================================== -->
<!-- MODAL HAPUS AKUN -->
<!-- ================================== -->

<?php if ($level_login === '1') : ?>

    <?php foreach ($data_akun as $akun) : ?>

        <?php if ((int)$akun['id_akun'] !== $id_login) : ?>

            <div class="modal fade"
                id="modalHapus<?= $akun['id_akun']; ?>">

                <div class="modal-dialog">

                    <div class="modal-content">

                        <div class="modal-header">

                            <h5 class="modal-title text-danger">
                                <i class="fas fa-trash"></i>
                                Hapus Akun
                            </h5>

                            <button type="button"
                                class="close"
                                data-dismiss="modal">

                                <span>&times;</span>

                            </button>

                        </div>

                        <div class="modal-body">

                            Yakin ingin menghapus akun

                            <strong>
                                <?= htmlspecialchars($akun['nama']); ?>
                            </strong>
                            ?

                        </div>

                        <div class="modal-footer">

                            <button type="button"
                                class="btn btn-secondary btn-sm"
                                data-dismiss="modal">

                                Batal

                            </button>

                            <a href="crud-modal.php?hapus=<?= $akun['id_akun']; ?>"
                                class="btn btn-danger btn-sm">

                                Hapus

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        <?php endif; ?>

    <?php endforeach; ?>

<?php endif; ?>

<!-- JAVASCRIPT -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>