<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Katalog Alat</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Katalog Alat</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card card-outline card-primary">
            <div class="card-header d-flex align-items-center">
              <h3 class="card-title">Daftar Inventaris MountainGear</h3>
              <div class="ms-auto">
                <a href="tambah_alat.php" class="btn btn-sm btn-primary">
                  <i class="bi bi-plus-lg me-1"></i> Tambah Alat
                </a>
              </div>
            </div>
            
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-striped table-hover align-middle m-0">
                  <thead class="table-dark">
                    <tr>
                      <th class="text-center">Kode</th>
                      <th>Nama Barang</th>
                      <th>Kategori</th>
                      <th class="text-center">Stok</th>
                      <th>Harga / Hari</th>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    // Query mengambil data dari database
                    $query = mysqli_query($koneksi, "SELECT * FROM alat ORDER BY id_alat DESC");
                    if (mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) {
                            // Penentuan warna badge stok
                            if ($row['stok'] == 0) {
                                $badge = '<span class="badge text-bg-danger">Kosong</span>';
                            } elseif ($row['stok'] <= 3) {
                                $badge = '<span class="badge text-bg-warning">'.$row['stok'].'</span>';
                            } else {
                                $badge = '<span class="badge text-bg-success">'.$row['stok'].'</span>';
                            }
                    ?>
                    <tr>
                      <td class="text-center fw-bold"><?= $row['kode_alat'] ?></td>
                      <td><?= $row['nama_alat'] ?></td>
                      <td><?= $row['kategori'] ?></td>
                      <td class="text-center"><?= $badge ?></td>
                      <td>Rp <?= number_format($row['harga_sewa'], 0, ',', '.') ?></td>
                      <td class="text-center">
                        <a href="edit_alat.php?id=<?= $row['id_alat'] ?>" class="btn btn-sm btn-outline-warning">
                          <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="proses_alat.php?aksi=hapus&id=<?= $row['id_alat'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus alat ini?')">
                          <i class="bi bi-trash"></i>
                        </a>
                      </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center py-3 text-muted">Belum ada data alat. Silakan tambah data baru!</td></tr>';
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include 'footer.php'; ?>