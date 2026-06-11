<?php 
include 'header.php'; 
include 'sidebar.php'; 

// Mengambil data pelanggan aktif
$q_pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE status_pelanggan='Aktif'");
// Mengambil data alat yang stoknya masih ada (> 0)
$q_alat = mysqli_query($koneksi, "SELECT * FROM alat WHERE stok > 0");
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Rental Baru</h3></div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-8 offset-md-2">
          <div class="card card-outline card-success">
            <div class="card-header"><h3 class="card-title">Form Input Penyewaan Alat</h3></div>
            
            <form action="proses_transaksi.php?aksi=tambah" method="post">
              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label">Pilih Pelanggan <span class="text-danger">*</span></label>
                  <select name="id_pelanggan" class="form-select" required>
                    <option value="" disabled selected>-- Cari Pelanggan --</option>
                    <?php while($p = mysqli_fetch_assoc($q_pelanggan)): ?>
                      <option value="<?= $p['id_pelanggan'] ?>"><?= $p['nama_pelanggan'] ?> (<?= $p['no_whatsapp'] ?>)</option>
                    <?php endwhile; ?>
                  </select>
                  <div class="form-text">Pelanggan belum ada? <a href="tambah_pelanggan.php">Tambah Data Pelanggan</a> dulu.</div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Pilih Alat <span class="text-danger">*</span></label>
                  <select name="id_alat" class="form-select" required>
                    <option value="" disabled selected>-- Pilih Alat Gunung --</option>
                    <?php while($a = mysqli_fetch_assoc($q_alat)): ?>
                      <option value="<?= $a['id_alat'] ?>"><?= $a['nama_alat'] ?> - Rp <?= number_format($a['harga_sewa'],0,',','.') ?>/hari (Stok: <?= $a['stok'] ?>)</option>
                    <?php endwhile; ?>
                  </select>
                </div>

                <div class="row mb-3">
                  <div class="col-md-6">
                    <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_pinjam" class="form-control" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_kembali" class="form-control" required>
                  </div>
                </div>

                <div class="row mb-3">
                  <div class="col-md-6">
                    <label class="form-label">Jaminan <span class="text-danger">*</span></label>
                    <select name="jaminan" class="form-select" required>
                      <option value="E-KTP">E-KTP</option>
                      <option value="SIM">SIM (A/C)</option>
                      <option value="KTM">KTM</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Uang Muka (DP)</label>
                    <div class="input-group">
                      <span class="input-group-text">Rp</span>
                      <input type="number" name="dp" class="form-control" value="0" required>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card-footer d-flex justify-content-between