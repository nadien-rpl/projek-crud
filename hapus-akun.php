<?php

session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    echo "<script>
        alert('login dulu');
        document.location.href = 'login.php';
    </script>";
    exit;
}

$title = 'Daftar Barang';

include 'config/app.php';

$id_akun = (int)$_GET['id_akun'];

if (delete_akun($id_akun) > 0) {
    echo "<script>
        alert('Data Barang Berhasil Dihapus');
        document.location.href = 'crud-modal.php';
    </script>";
} else {
    echo "<script>
        alert('Data Barang Gagal Dihapus');
        document.location.href = 'crud-modal.php';
    </script>";
}

?>