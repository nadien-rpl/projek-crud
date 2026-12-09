<?php
session_start();

// Membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    echo "<script>
        alert('Login dulu');
        document.location.href = 'login.php';
    </script>";
    exit;
}

// Membatasi halaman sesuai user login
if ($_SESSION["level"] != 1 && $_SESSION["level"] != 2) {
    echo "<script>
        alert('Perhatian, anda tidak memiliki hak akses');
        document.location.href = 'crud-modal.php';
    </script>";
    exit;
}

$title = 'Daftar Barang';

include 'layout2/header.php';

// Mengambil data barang
$data_barang = select("SELECT * FROM `data barang` ORDER BY id_barang ASC");
?>

<div class="container mt-5">

    <h1 class="text-center">DATA BARANG</h1>

    <a href="tambah-mahasiswa.php" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle-fill"></i> Tambah
    </a>

    <table id="example" class="table table-bordered table-striped mt-3">

        <thead>
            <tr>
                <th>NO</th>
                <th>MENU</th>
                <th>HARGA</th>
                <th>BARCODE</th>
                <th>JUMLAH</th>
                <th>TANGGAL</th>
                <th>AKSI</th>
            </tr>
        </thead>

        <tbody>

            <?php $no = 1; ?>

            <?php foreach ($data_barang as $barang) : ?>

                <?php
                // Membuat barcode otomatis jika kosong
                $kode_barcode = !empty($barang['barcode'])
                    ? $barang['barcode']
                    : 'BRG' . str_pad($barang['id_barang'], 5, '0', STR_PAD_LEFT);
                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= htmlspecialchars($barang['nama']); ?></td>

                    <td>
                        Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?>
                    </td>

                    <!-- Barcode -->
                    <td class="text-center">
                        <img
                            src="barcode.php?codetype=code128&size=40&sizefactor=2&text=<?= urlencode($kode_barcode); ?>&print=true&format=svg"
                            alt="Barcode"
                        >
                        <br>
                        <?= htmlspecialchars($kode_barcode); ?>
                    </td>

                    <td><?= $barang['jumlah']; ?></td>

                    <td><?= $barang['tanggal']; ?></td>

                    <td width="15%" class="text-center">

                        <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>"
                           class="btn btn-primary">
                            Ubah
                        </a>

                        <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Yakin Data Barang Akan Dihapus?');">
                            Hapus
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?php include 'layout2/footer.php'; ?>