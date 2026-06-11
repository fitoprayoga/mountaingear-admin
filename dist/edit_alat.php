<?php 
include 'header.php'; 
include 'sidebar.php'; 

// Ambil ID dari URL
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM alat WHERE id_alat='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='katalog_alat.php';</script>";
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Edit Alat</h3></div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-6 offset-md-3">
          <div class="card card-outline card-warning">
            <div class="card-header"><h3 class="card-title">Form Ubah Data Alat</h3></div>
            
            <form action="proses_alat.php?aksi=edit" method="post">
              <input type="hidden" name="id_alat" value="<?= $data['id_alat'] ?>">
              
              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label">Kode Alat</label>
                  <input type="text" name="kode_alat" class="form-control" value="<?= $data['kode_alat'] ?>" required />
                </div>
                <div class="mb-3">
                  <label class="form-label">Nama Alat</label>
                  <input type="text" name="nama_alat" class="form-control" value="<?= $data['nama_alat'] ?>" required />
                </div>
                <div class="mb-3">
                  <label class="form-label">Kategori</label>
                  <select name="kategori" class="form-select" required>
                    <option value="Tenda" <?= ($data['kategori'] == 'Tenda') ? 'selected' : ''; ?>>Tenda</option>
                    <option value="Carrier" <?= ($data['kategori'] == 'Carrier') ? 'selected' : ''; ?>>Carrier / Tas</option>
                    <option value="Alat Masak" <?= ($data['kategori'] == 'Alat Masak') ? 'selected' : ''; ?>>Alat Masak</option>
                    <option value="Sepatu" <?= ($data['kategori'] == 'Sepatu') ? 'selected' : ''; ?>>Sepatu</option>
                    <option value="Aksesoris" <?= ($data['kategori'] == 'Aksesoris') ? 'selected' : ''; ?>>Aksesoris (SB, Matras, dll)</option>
                  </select>
                </div>
                <div class="row">
                  <div class="col-6 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" value="<?= $data['stok'] ?>" min="0" required />
                  </div>
                  <div class="col-6 mb-3">
                    <label class="form-label">Harga Sewa / Hari</label>
                    <div class="input-group">
                      <span class="input-group-text">Rp</span>
                      <input type="number" name="harga_sewa" class="form-control" value="<?= $data['harga_sewa'] ?>" required />
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-between">
                <a href="katalog_alat.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-warning text-dark fw-bold">Update Data</button>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include 'footer.php'; ?>