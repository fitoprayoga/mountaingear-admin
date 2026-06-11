<?php
include 'koneksi.php';

$aksi = $_GET['aksi'];

// 1. PROSES TAMBAH DATA
if ($aksi == 'tambah') {
    $kode_alat  = $_POST['kode_alat'];
    $nama_alat  = $_POST['nama_alat'];
    $kategori   = $_POST['kategori'];
    $stok       = $_POST['stok'];
    $harga_sewa = $_POST['harga_sewa'];

    $query = "INSERT INTO alat (kode_alat, nama_alat, kategori, stok, harga_sewa) 
              VALUES ('$kode_alat', '$nama_alat', '$kategori', '$stok', '$harga_sewa')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: katalog_alat.php");
    } else {
        echo "Gagal menambah data: " . mysqli_error($koneksi);
    }
}

// 2. PROSES EDIT DATA
if ($aksi == 'edit') {
    $id_alat    = $_POST['id_alat'];
    $kode_alat  = $_POST['kode_alat'];
    $nama_alat  = $_POST['nama_alat'];
    $kategori   = $_POST['kategori'];
    $stok       = $_POST['stok'];
    $harga_sewa = $_POST['harga_sewa'];

    $query = "UPDATE alat SET 
              kode_alat='$kode_alat', 
              nama_alat='$nama_alat', 
              kategori='$kategori', 
              stok='$stok', 
              harga_sewa='$harga_sewa' 
              WHERE id_alat='$id_alat'";
              
    if (mysqli_query($koneksi, $query)) {
        header("Location: katalog_alat.php");
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}

// 3. PROSES HAPUS DATA
if ($aksi == 'hapus') {
    $id = $_GET['id'];

    $query = "DELETE FROM alat WHERE id_alat='$id'";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: katalog_alat.php");
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
}
?>