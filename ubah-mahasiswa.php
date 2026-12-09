<?php
session_start();

// Koneksi ke database (mendukung variabel $koneksi maupun $db)
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");
$db = $koneksi; // Agar fungsi update_mahasiswa / controller tidak error

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Panggil file controller tempat fungsi select() dan update_mahasiswa berada
include 'config/controller.php'; 

// Membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Login dulu!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

$title = 'Ubah Mahasiswa';

// Ambil ID mahasiswa dari URL
if (!isset($_GET['id_mahasiswa'])) {
    echo "<script>
        alert('ID Mahasiswa tidak ditemukan!');
        document.location.href = 'mahasiswa.php';
    </script>";
    exit;
}

$id_mahasiswa = (int) $_GET['id_mahasiswa'];

// Ambil data mahasiswa
$hasil = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa");

// Cek apakah data tersedia
if (empty($hasil)) {
    echo "<script>
        alert('Data Mahasiswa tidak ditemukan!');
        document.location.href = 'mahasiswa.php';
    </script>";
    exit;
}

$mahasiswa = $hasil[0];

// Proses ubah mahasiswa
if (isset($_POST['ubah'])) {

    if (update_mahasiswa($_POST) > 0) {

        echo "<script>
            alert('Data Mahasiswa Berhasil Diubah');
            document.location.href = 'mahasiswa.php';
        </script>";

    } else {

        echo "<script>
            alert('Data Mahasiswa Gagal Diubah');
        </script>";
    }
}

// Menyiapkan data lama
$prodi = $mahasiswa['prodi'] ?? '';
$jk = $mahasiswa['jk'] ?? '';
$foto = $mahasiswa['foto'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Ubah Mahasiswa</title>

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
            <h1 class="m-0"><i class="fas fa-user-edit"></i> Ubah Mahasiswa</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="mahasiswa.php">Data Mahasiswa</a></li>
              <li class="breadcrumb-item active">Ubah Mahasiswa</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">

        <!-- Card Form Ubah Mahasiswa -->
        <div class="card">
          <div class="card-header bg-white">
            <h3 class="card-title font-weight-bold">Form Ubah Mahasiswa</h3>
          </div>
          <div class="card-body">
            
            <form action="" method="post" enctype="multipart/form-data" id="formMahasiswa">

                <!-- ID Mahasiswa -->
                <input
                    type="hidden"
                    name="id_mahasiswa"
                    value="<?= (int) $mahasiswa['id_mahasiswa']; ?>"
                >

                <!-- Foto Lama -->
                <input
                    type="hidden"
                    name="fotoLama"
                    value="<?= htmlspecialchars($foto, ENT_QUOTES, 'UTF-8'); ?>"
                >

                <!-- Nama -->
                <div class="mb-3">
                    <label for="nama" class="form-label font-weight-bold">Nama Mahasiswa</label>
                    <input
                        type="text"
                        class="form-control"
                        id="nama"
                        name="nama"
                        value="<?= htmlspecialchars($mahasiswa['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

                <div class="row">
                    <!-- Jurusan -->
                    <div class="mb-3 col-md-6">
                        <label for="prodi" class="form-label font-weight-bold">Jurusan</label>
                        <select name="prodi" id="prodi" class="form-control" required>
                            <option value="Rekayasa Perangkat Lunak"
                                <?= in_array($prodi, ['Rekayasa Perangkat Lunak', 'REKAYASA PERANGKAT LUNAK']) ? 'selected' : ''; ?>>
                                REKAYASA PERANGKAT LUNAK
                            </option>
                            <option value="Teknik Kendaraan Ringan"
                                <?= in_array($prodi, ['Teknik Kendaraan Ringan', 'TEKNIK KENDARAAN RINGAN']) ? 'selected' : ''; ?>>
                                TEKNIK KENDARAAN RINGAN
                            </option>
                            <option value="Teknik Sepeda Motor"
                                <?= in_array($prodi, ['Teknik Sepeda Motor', 'TEKNIK SEPEDA MOTOR']) ? 'selected' : ''; ?>>
                                TEKNIK SEPEDA MOTOR
                            </option>
                            <option value="Aphp"
                                <?= in_array($prodi, ['Aphp', 'APHP']) ? 'selected' : ''; ?>>
                                APHP
                            </option>
                            <option value="Atph"
                                <?= in_array($prodi, ['Atph', 'ATPH']) ? 'selected' : ''; ?>>
                                ATPH
                            </option>
                            <option value="Tl"
                                <?= in_array($prodi, ['Tl', 'TL']) ? 'selected' : ''; ?>>
                                TEKNIK LOGISTIK
                            </option>
                        </select>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="mb-3 col-md-6">
                        <label for="jk" class="form-label font-weight-bold">Jenis Kelamin</label>
                        <select name="jk" id="jk" class="form-control" required>
                            <option value="Laki-Laki"
                                <?= $jk == 'Laki-Laki' ? 'selected' : ''; ?>>
                                Laki-Laki
                            </option>
                            <option value="Perempuan"
                                <?= $jk == 'Perempuan' ? 'selected' : ''; ?>>
                                Perempuan
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Telepon -->
                <div class="mb-3">
                    <label for="telepon" class="form-label font-weight-bold">Telepon</label>
                    <input
                        type="text"
                        class="form-control"
                        id="telepon"
                        name="telepon"
                        value="<?= htmlspecialchars($mahasiswa['telepon'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label font-weight-bold">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($mahasiswa['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

                <!-- Alamat dengan CKEditor -->
                <div class="mb-3">
                    <label for="alamat" class="form-label font-weight-bold">Alamat</label>
                    <textarea
                        name="alamat"
                        id="alamat"
                        class="form-control"
                        rows="5"
                    ><?= htmlspecialchars($mahasiswa['alamat'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <!-- Foto -->
                <div class="mb-3">
                    <label for="foto" class="form-label font-weight-bold">Foto</label>
                    <input
                        type="file"
                        class="form-control"
                        id="foto"
                        name="foto"
                        accept=".jpg,.jpeg,.png"
                        onchange="previewImg()"
                    >

                    <p class="mt-2 mb-1">
                        <small>Gambar Sebelumnya</small>
                    </p>

                    <?php if ($foto != '') : ?>
                        <img
                            src="assets/img/<?= htmlspecialchars($foto, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="Foto Mahasiswa"
                            width="100"
                            class="img-thumbnail mb-2"
                        >
                    <?php endif; ?>

                    <div>
                        <img
                            src=""
                            alt="Preview Foto Baru"
                            class="img-thumbnail img-preview mt-2"
                            width="100"
                            style="display:none;"
                        >
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="mt-4">
                    <button type="submit" name="ubah" class="btn btn-primary btn-sm">
                        <i class="fas fa-save"></i> Ubah
                    </button>
                    <a href="mahasiswa.php" class="btn btn-secondary btn-sm ml-1">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

            </form>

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

<!-- Memanggil CKEditor 4.22.1 -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

<script>
// Mengaktifkan CKEditor pada bagian alamat
if (typeof CKEDITOR !== 'undefined') {
    CKEDITOR.replace('alamat', {
        height: 200
    });

    // Memasukkan isi editor ke textarea saat form disimpan
    document.getElementById('formMahasiswa').addEventListener('submit', function () {
        if (CKEDITOR.instances.alamat) {
            CKEDITOR.instances.alamat.updateElement();
        }
    });
} else {
    console.error('CKEditor gagal dimuat!');
    alert('CKEditor gagal dimuat. Periksa koneksi internet.');
}

// Preview Foto
function previewImg() {
    const foto = document.querySelector('#foto');
    const imgPreview = document.querySelector('.img-preview');

    if (foto.files && foto.files[0]) {
        const fileFoto = new FileReader();

        fileFoto.onload = function(e) {
            imgPreview.src = e.target.result;
            imgPreview.style.display = 'block';
        };

        fileFoto.readAsDataURL(foto.files[0]);
    } else {
        imgPreview.src = '';
        imgPreview.style.display = 'none';
    }
}
</script>

</body>
</html>