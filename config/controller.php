<?php

// ==========================================
// FUNGSI MENAMPILKAN DATA (READ)
// ==========================================

// Mengambil dan menampilkan seluruh data dari database
function select($query)
{
    global $db;

    $result = mysqli_query($db, $query);

    if (!$result) {
        die("Query gagal: " . mysqli_error($db));
    }

    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}


// ==========================================
// CRUD BARANG
// ==========================================

// CREATE: Menambahkan data barang ke database
function create_barang($post)
{
    global $db;

    $nama    = mysqli_real_escape_string($db, $post['nama']);
    $jumlah  = (int)$post['jumlah'];
    $harga   = (int)$post['harga'];
    $barcode = rand(100000, 999999);

    $query = "INSERT INTO `data barang`
              (nama, jumlah, harga, barcode, tanggal)
              VALUES ('$nama', $jumlah, $harga, '$barcode', CURRENT_TIMESTAMP())";

    return mysqli_query($db, $query) ? 1 : 0;
}


// UPDATE: Mengubah data barang berdasarkan ID
function update_barang($data)
{
    global $db;

    $id_barang = (int)$data['id_barang'];
    $nama = mysqli_real_escape_string($db, $data['nama']);
    $jumlah = (int)$data['jumlah'];
    $harga = (int)$data['harga'];

    $query = "UPDATE `data barang` SET
              nama = '$nama',
              jumlah = $jumlah,
              harga = $harga
              WHERE id_barang = $id_barang";

    return mysqli_query($db, $query) ? 1 : 0;
}


// DELETE: Menghapus data barang berdasarkan ID
function delete_barang($id_barang)
{
    global $db;

    $id_barang = (int)$id_barang;

    $query = "DELETE FROM `data barang`
              WHERE id_barang = $id_barang";

    return mysqli_query($db, $query) ? 1 : 0;
}


// ==========================================
// CRUD MAHASISWA
// ==========================================

// CREATE: Menambahkan data mahasiswa beserta foto
function create_mahasiswa($post)
{
    global $db;

    $nama = mysqli_real_escape_string($db, $post['nama']);
    $prodi = mysqli_real_escape_string($db, $post['prodi']);
    $jk = mysqli_real_escape_string($db, $post['jk']);
    $telepon = mysqli_real_escape_string($db, $post['telepon']);
    $email = mysqli_real_escape_string($db, $post['email']);
    $alamat = mysqli_real_escape_string($db, $post['alamat']);

    // Memanggil fungsi upload foto
    $foto = upload_file();

    if (!$foto) {
        return 0;
    }

    $query = "INSERT INTO mahasiswa
              (nama, prodi, jk, telepon, email, alamat, foto)
              VALUES
              ('$nama', '$prodi', '$jk', '$telepon',
               '$email', '$alamat', '$foto')";

    if (!mysqli_query($db, $query)) {
        unlink('assets/img/' . $foto);
        return 0;
    }

    return 1;
}


// UPDATE: Mengubah data mahasiswa berdasarkan ID
function update_mahasiswa($post)
{
    global $db;

    $id_mahasiswa = (int)$post['id_mahasiswa'];

    $nama = mysqli_real_escape_string($db, $post['nama']);
    $prodi = mysqli_real_escape_string($db, $post['prodi']);
    $jk = mysqli_real_escape_string($db, $post['jk']);
    $telepon = mysqli_real_escape_string($db, $post['telepon']);
    $email = mysqli_real_escape_string($db, $post['email']);
    $alamat = mysqli_real_escape_string($db, $post['alamat']);

    $fotoLama = mysqli_real_escape_string($db, $post['fotoLama']);

    // Mengecek apakah pengguna mengunggah foto baru
    if ($_FILES['foto']['error'] == 4) {
        $foto = $fotoLama;
    } else {
        $foto = upload_file();

        if (!$foto) {
            return 0;
        }
    }

    $query = "UPDATE mahasiswa SET
              nama = '$nama',
              prodi = '$prodi',
              jk = '$jk',
              telepon = '$telepon',
              email = '$email',
              alamat = '$alamat',
              foto = '$foto'
              WHERE id_mahasiswa = $id_mahasiswa";

    if (!mysqli_query($db, $query)) {
        if ($foto != $fotoLama) {
            unlink('assets/img/' . $foto);
        }
        return 0;
    }

    // Menghapus foto lama jika sudah diganti dengan foto baru
    if ($foto != $fotoLama && !empty($fotoLama)) {
        $path = 'assets/img/' . $fotoLama;

        if (file_exists($path)) {
            unlink($path);
        }
    }

    return 1;
}


// ==========================================
// FUNGSI UPLOAD FOTO MAHASISWA
// ==========================================

// Mengunggah foto dan memvalidasi jenis serta ukuran file
function upload_file()
{
    if (!isset($_FILES['foto'])) {
        return false;
    }

    $namaFile = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error = $_FILES['foto']['error'];
    $tmpName = $_FILES['foto']['tmp_name'];

    // Mengecek apakah foto sudah dipilih
    if ($error === 4) {
        echo "<script>alert('Pilih foto terlebih dahulu!');</script>";
        return false;
    }

    if ($error !== 0) {
        return false;
    }

    // Menentukan ekstensi foto yang diperbolehkan
    $ekstensiValid = ['jpg', 'jpeg', 'png'];

    $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensi, $ekstensiValid)) {
        echo "<script>alert('File harus JPG, JPEG, atau PNG!');</script>";
        return false;
    }

    // Mengecek ukuran foto maksimal 2 MB
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran foto maksimal 2 MB!');</script>";
        return false;
    }

    $folder = 'assets/img/';

    if (!is_dir($folder)) {
        return false;
    }

    // Membuat nama file baru agar tidak terjadi duplikasi
    $namaFileBaru = uniqid() . '.' . $ekstensi;

    // Memindahkan foto ke folder assets/img
    if (!move_uploaded_file($tmpName, $folder . $namaFileBaru)) {
        return false;
    }

    return $namaFileBaru;
}


// DELETE: Menghapus data mahasiswa beserta foto
function delete_mahasiswa($id_mahasiswa)
{
    global $db;

    $id_mahasiswa = (int)$id_mahasiswa;

    // Mengambil data mahasiswa berdasarkan ID
    $data = select("SELECT * FROM mahasiswa
                    WHERE id_mahasiswa = $id_mahasiswa");

    if (empty($data)) {
        return 0;
    }

    $foto = $data[0]['foto'];

    // Menghapus data mahasiswa dari database
    $query = "DELETE FROM mahasiswa
              WHERE id_mahasiswa = $id_mahasiswa";

    if (!mysqli_query($db, $query)) {
        return 0;
    }

    // Menghapus file foto dari folder
    if (!empty($foto)) {
        $path = 'assets/img/' . $foto;

        if (file_exists($path)) {
            unlink($path);
        }
    }

    return 1;
}


// ==========================================
// CRUD AKUN
// ==========================================

// CREATE: Menambahkan akun baru
function create_akun($post)
{
    global $db;

    $nama = mysqli_real_escape_string($db, $post['nama']);
    $username = mysqli_real_escape_string($db, $post['username']);
    $email = mysqli_real_escape_string($db, $post['email']);

    // Mengamankan password menggunakan password_hash
    $password = password_hash($post['password'], PASSWORD_DEFAULT);

    $level = (int)$post['level'];

    $query = "INSERT INTO akun
              (nama, username, email, password, level)
              VALUES
              ('$nama', '$username', '$email', '$password', $level)";

    return mysqli_query($db, $query) ? 1 : 0;
}


// UPDATE: Mengubah data akun berdasarkan ID
function update_akun($post)
{
    global $db;

    $id_akun = (int)$post['id_akun'];

    $nama = mysqli_real_escape_string($db, $post['nama']);
    $username = mysqli_real_escape_string($db, $post['username']);
    $email = mysqli_real_escape_string($db, $post['email']);
    $level = (int)$post['level'];

    // Jika password diisi, password akan diperbarui
    if (!empty($post['password'])) {

        $password = password_hash($post['password'], PASSWORD_DEFAULT);

        $query = "UPDATE akun SET
                  nama = '$nama',
                  username = '$username',
                  email = '$email',
                  password = '$password',
                  level = $level
                  WHERE id_akun = $id_akun";

    } else {

        // Jika password kosong, password lama tetap digunakan
        $query = "UPDATE akun SET
                  nama = '$nama',
                  username = '$username',
                  email = '$email',
                  level = $level
                  WHERE id_akun = $id_akun";
    }

    return mysqli_query($db, $query) ? 1 : 0;
}


// DELETE: Menghapus akun berdasarkan ID
function delete_akun($id_akun)
{
    global $db;

    $id_akun = (int)$id_akun;

    $query = "DELETE FROM akun
              WHERE id_akun = $id_akun";

    return mysqli_query($db, $query) ? 1 : 0;
}