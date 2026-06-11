<?php 
include 'header.php'; 
include 'sidebar.php'; 
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row"><div class="col-sm-6"><h3 class="mb-0">Status Sewa & Pengembalian</h3></div></div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card card-outline card-warning">
            <div class="card-header">
              <h3 class="card-title">Daftar Transaksi Aktif</h3>
            </div>
            
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover align-middle m-0">
                  <thead class="table-light">
                    <tr>
                      <th class="text-center">ID Trx</th>
                      <th>Nama Penyewa</th>
                      <th>Alat</th>
                      <th class="text-center">Tgl Pinjam</th>
                      <th class="text-center">Tgl Kembali</th>
                      <th class="text-center">Status</th>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    // Query JOIN untuk menggabungkan 3 tabel sekaligus
                    $q_trx = mysqli_query($koneksi, "
                        SELECT t.*, p.nama_pelanggan, a.nama_alat 
                        FROM transaksi t 
                        JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan 
                        JOIN alat a ON t.id_alat = a.id_alat 
                        ORDER BY t.id_transaksi DESC
                    ");

                    if (mysqli_num_rows($q_trx) > 0) {
                        while ($row = mysqli_fetch_assoc($q_trx)) {
                            // Mewarnai badge status
                            $badge_color = ($row['status_sewa'] == 'Selesai') ? 'text-bg-secondary' : 'text-bg-success';
                    ?>
                    <tr>
                      <td class="text-center fw-bold">TRX-<?= $row['id_transaksi'] ?></td>
                      <td class="fw-semibold text-primary"><?= $row['nama_pelanggan'] ?></td>
                      <td><?= $row['nama_alat'] ?></td>
                      <td class="text-center"><?= date('d M Y', strtotime($row['tgl_pinjam'])) ?></td>
                      <td class="text-center"><?= date('d M Y', strtotime($row['tgl_kembali'])) ?></td>
                      <td class="text-center"><span class="badge <?= $badge_color ?>"><?= $row['status_sewa'] ?></span></td>
                      <td class="text-center">
                        <?php if($row['status_sewa'] != 'Selesai'): ?>
                          <a href="proses_transaksi.php?aksi=kembali&id_trx=<?= $row['id_transaksi'] ?>&id_alat=<?= $row['id_alat'] ?>" 
                             class="btn btn-sm btn-success fw-bold" onclick="return confirm('Proses pengembalian alat ini?')">
                             <i class="bi bi-check-circle me-1"></i> Kembalikan
                          </a>
                        <?php else: ?>
                          <span class="text-muted"><i class="bi bi-check2-all"></i> Tuntas</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="7" class="text-center py-3 text-muted">Belum ada transaksi sewa.</td></tr>';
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