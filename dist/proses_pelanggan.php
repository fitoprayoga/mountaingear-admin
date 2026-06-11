<?php
include 'koneksi.php';

$aksi = $_GET['aksi'];

if ($aksi == 'tambah') {
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $no_whatsapp    = $_POST['no_whatsapp'];
    $tipe_pelanggan = $_POST['tipe_pelanggan'];

    $query = "INSERT INTO pelanggan (nama_pelanggan, no_whatsapp, tipe_pelanggan) 
              VALUES ('$nama_pelanggan', '$no_whatsapp', '$tipe_pelanggan')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: data_pelanggan.php");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

if ($aksi == 'edit') {
    $id_pelanggan   = $_POST['id_pelanggan'];
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $no_whatsapp    = $_POST['no_whatsapp'];
    $tipe_pelanggan = $_POST['tipe_pelanggan'];

    $query = "UPDATE pelanggan SET 
              nama_pelanggan='$nama_pelanggan', 
              no_whatsapp='$no_whatsapp', 
              tipe_pelanggan='$tipe_pelanggan' 
              WHERE id_pelanggan='$id_pelanggan'";
              
    if (mysqli_query($koneksi, $query)) {
        header("Location: data_pelanggan.php");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

if ($aksi == 'hapus') {
    $id = $_GET['id'];
    if (mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan='$id'")) {
        header("Location: data_pelanggan.php");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>