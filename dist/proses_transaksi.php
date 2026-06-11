<?php
include 'koneksi.php';

$aksi = $_GET['aksi'];

// PROSES INPUT RENTAL BARU
if ($aksi == 'tambah') {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_alat      = $_POST['id_alat'];
    $tgl_pinjam   = $_POST['tgl_pinjam'];
    $tgl_kembali  = $_POST['tgl_kembali'];
    $jaminan      = $_POST['jaminan'];
    $dp           = $_POST['dp'];

    // 1. Masukkan data ke tabel transaksi
    $query_insert = "INSERT INTO transaksi (id_pelanggan, id_alat, tgl_pinjam, tgl_kembali, jaminan, dp, status_sewa) 
                     VALUES ('$id_pelanggan', '$id_alat', '$tgl_pinjam', '$tgl_kembali', '$jaminan', '$dp', 'Sedang Sewa')";
    
    if (mysqli_query($koneksi, $query_insert)) {
        // 2. Kurangi stok alat di tabel alat
        mysqli_query($koneksi, "UPDATE alat SET stok = stok - 1 WHERE id_alat = '$id_alat'");
        header("Location: status_sewa.php");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

// PROSES PENGEMBALIAN ALAT
if ($aksi == 'kembali') {
    $id_trx  = $_GET['id_trx'];
    $id_alat = $_GET['id_alat'];

    // 1. Ubah status sewa jadi Selesai
    $query_update = "UPDATE transaksi SET status_sewa = 'Selesai' WHERE id_transaksi = '$id_trx'";

    if (mysqli_query($koneksi, $query_update)) {
        // 2. Tambahkan kembali stok alat di tabel alat
        mysqli_query($koneksi, "UPDATE alat SET stok = stok + 1 WHERE id_alat = '$id_alat'");
        header("Location: status_sewa.php");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>