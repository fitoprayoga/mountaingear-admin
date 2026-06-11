<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Tambah Alat</h3></div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-6 offset-md-3">
          <div class="card card-outline card-primary">
            <div class="card-header"><h3 class="card-title">Form Tambah Alat Gunung</h3></div>
            
            <form action="proses_alat.php?aksi=tambah" method="post">
              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label">Kode Alat</label>
                  <input type="text" name="kode_alat" class="form-control" placeholder="Contoh: TND-01" required />
                </div>
                <div class="mb-3">
                  <label class="form-label">Nama Alat</label>
                  <input type="text" name="nama_alat" class="form-control" placeholder="Contoh: Consina Magnum 4" required />
                </div>
                <div class="mb-3">
                  <label class="form-label">Kategori</label>
                  <select name="kategori" class="form-select" required>
                    <option value="" disabled selected>Pilih Kategori...</option>
                    <option value="Tenda">Tenda</option>
                    <option value="Carrier">Carrier / Tas</option>
                    <option value="Alat Masak">Alat Masak</option>
                    <option value="Sepatu">Sepatu</option>
                    <option value="Aksesoris">Aksesoris (SB, Matras, dll)</option>
                  </select>
                </div>
                <div class="row">
                  <div class="col-6 mb-3">
                    <label class="form-label">Stok Awal</label>
                    <input type="number" name="stok" class="form-control" value="1" min="0" required />
                  </div>
                  <div class="col-6 mb-3">
                    <label class="form-label">Harga Sewa / Hari</label>
                    <div class="input-group">
                      <span class="input-group-text">Rp</span>
                      <input type="number" name="harga_sewa" class="form-control" placeholder="0" required />
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-between">
                <a href="katalog_alat.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Data</button>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include 'footer.php'; ?>