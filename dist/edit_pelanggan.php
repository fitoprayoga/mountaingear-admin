<?php 
include 'header.php'; 
include 'sidebar.php'; 

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan='$id'");
$data = mysqli_fetch_assoc($query);
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row"><div class="col-sm-6"><h3 class="mb-0">Edit Pelanggan</h3></div></div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-6 offset-md-3">
          <div class="card card-outline card-primary">
            <div class="card-header"><h3 class="card-title">Ubah Data Pelanggan</h3></div>
            
            <form action="proses_pelanggan.php?aksi=edit" method="post">
              <input type="hidden" name="id_pelanggan" value="<?= $data['id_pelanggan'] ?>">
              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label">Nama Lengkap</label>
                  <input type="text" name="nama_pelanggan" class="form-control" value="<?= $data['nama_pelanggan'] ?>" required />
                </div>
                <div class="mb-3">
                  <label class="form-label">No. WhatsApp</label>
                  <input type="text" name="no_whatsapp" class="form-control" value="<?= $data['no_whatsapp'] ?>" required />
                </div>
                <div class="mb-3">
                  <label class="form-label">Tipe Pelanggan</label>
                  <select name="tipe_pelanggan" class="form-select" required>
                    <option value="Personal" <?= ($data['tipe_pelanggan'] == 'Personal') ? 'selected' : ''; ?>>Personal</option>
                    <option value="Instansi/Klub" <?= ($data['tipe_pelanggan'] == 'Instansi/Klub') ? 'selected' : ''; ?>>Instansi / Klub</option>
                    <option value="VIP Member" <?= ($data['tipe_pelanggan'] == 'VIP Member') ? 'selected' : ''; ?>>VIP Member</option>
                  </select>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-between">
                <a href="data_pelanggan.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update Data</button>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include 'footer.php'; ?>