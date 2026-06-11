<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Data Pelanggan</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Pelanggan</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      
      <div class="row">
        <div class="col-12">
          <div class="card card-outline card-secondary">
            <div class="card-header d-flex align-items-center">
              <h3 class="card-title fw-bold m-0"><i class="bi bi-person-lines-fill me-2"></i> Daftar Semua Pelanggan</h3>
              <div class="ms-auto">
                <a href="tambah_pelanggan.php" class="btn btn-sm btn-info text-white fw-bold">
                  <i class="bi bi-person-plus-fill me-1"></i> Tambah Pelanggan
                </a>
              </div>
            </div>

            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover align-middle m-0">
                  <thead class="table-light">
                    <tr>
                      <th class="text-center">ID Pelanggan</th>
                      <th>Nama Pelanggan</th>
                      <th class="text-center">Tipe</th>
                      <th class="text-center">No. WhatsApp</th>
                      <th class="text-center">Status</th>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $query = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
                    if (mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) {
                            $inisial = strtoupper(substr($row['nama_pelanggan'], 0, 2));
                    ?>
                    <tr>
                      <td class="text-center fw-bold text-info">PLG-<?= $row['id_pelanggan'] ?></td>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white me-2" style="width: 32px; height: 32px; font-size: 13px;"><?= $inisial ?></div>
                          <span class="fw-semibold"><?= $row['nama_pelanggan'] ?></span>
                        </div>
                      </td>
                      <td class="text-center">
                        <span class="badge <?= ($row['tipe_pelanggan'] == 'VIP Member') ? 'text-bg-warning' : 'text-bg-secondary'; ?> px-2">
                          <?= $row['tipe_pelanggan'] ?>
                        </span>
                      </td>
                      <td class="text-center"><?= $row['no_whatsapp'] ?></td>
                      <td class="text-center"><span class="badge text-bg-success"><?= $row['status_pelanggan'] ?></span></td>
                      <td class="text-center">
                        <div class="btn-group">
                          <a href="edit_pelanggan.php?id=<?= $row['id_pelanggan'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                          <a href="proses_pelanggan.php?aksi=hapus&id=<?= $row['id_pelanggan'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Hapus pelanggan ini?')"><i class="bi bi-trash"></i></a>
                        </div>
                      </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center py-3 text-muted">Belum ada data pelanggan.</td></tr>';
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