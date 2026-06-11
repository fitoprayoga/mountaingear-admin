<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row"><div class="col-sm-6"><h3 class="mb-0">Tambah Pelanggan</h3></div></div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-6 offset-md-3">
          <div class="card card-outline card-info">
            <div class="card-header"><h3 class="card-title">Form Pelanggan Baru</h3></div>
            
            <form action="proses_pelanggan.php?aksi=tambah" method="post">
              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label">Nama Lengkap</label>
                  <input type="text" name="nama_pelanggan" class="form-control" placeholder="Nama Pelanggan" required />
                </div>
                <div class="mb-3">
                  <label class="form-label">No. WhatsApp</label>
                  <input type="text" name="no_whatsapp" class="form-control" placeholder="08xxxxxxxxxx" required />
                </div>
                <div class="mb-3">
                  <label class="form-label">Tipe Pelanggan</label>
                  <select name="tipe_pelanggan" class="form-select" required>
                    <option value="Personal">Personal</option>
                    <option value="Instansi/Klub">Instansi / Klub</option>
                    <option value="VIP Member">VIP Member</option>
                  </select>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-between">
                <a href="data_pelanggan.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-info text-white">Simpan Pelanggan</button>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include 'footer.php'; ?>