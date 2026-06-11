<?php 
include 'header.php'; 
include 'sidebar.php'; 

// 1. Query Hitung Total Stok Alat
$q_stok = mysqli_query($koneksi, "SELECT SUM(stok) as total_stok FROM alat");
$d_stok = mysqli_fetch_assoc($q_stok);
$total_stok = $d_stok['total_stok'] ? $d_stok['total_stok'] : 0;

// 2. Query Hitung Jumlah Alat yang Sedang Disewa
$q_sewa = mysqli_query($koneksi, "SELECT COUNT(*) as total_sewa FROM transaksi WHERE status_sewa='Sedang Sewa'");
$d_sewa = mysqli_fetch_assoc($q_sewa);
$total_sewa = $d_sewa['total_sewa'];

// 3. Query Hitung Jumlah Transaksi Selesai
$q_selesai = mysqli_query($koneksi, "SELECT COUNT(*) as total_selesai FROM transaksi WHERE status_sewa='Selesai'");
$d_selesai = mysqli_fetch_assoc($q_selesai);
$total_selesai = $d_selesai['total_selesai'];

// 4. Query Hitung Total Pendapatan dari Uang Muka (DP)
$q_pendapatan = mysqli_query($koneksi, "SELECT SUM(dp) as total_masuk FROM transaksi");
$d_pendapatan = mysqli_fetch_assoc($q_pendapatan);
$total_masuk = $d_pendapatan['total_masuk'] ? $d_pendapatan['total_masuk'] : 0;
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Command Center</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      
      <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box border shadow-sm" style="border-radius: 10px;">
            <span class="info-box-icon text-bg-primary rounded-3 m-2">
              <i class="bi bi-box-seam"></i>
            </span>
            <div class="info-box-content mt-2">
              <span class="info-box-text text-muted fs-7">Total Stok Alat</span>
              <span class="info-box-number fs-5"><?= $total_stok ?> <small class="text-muted fs-7">Unit</small></span>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box border shadow-sm" style="border-radius: 10px;">
            <span class="info-box-icon text-bg-danger rounded-3 m-2">
              <i class="bi bi-tools"></i>
            </span>
            <div class="info-box-content mt-2">
              <span class="info-box-text text-muted fs-7">Sedang Disewa</span>
              <span class="info-box-number fs-5"><?= $total_sewa ?> <small class="text-muted fs-7">Transaksi</small></span>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box border shadow-sm" style="border-radius: 10px;">
            <span class="info-box-icon text-bg-success rounded-3 m-2">
              <i class="bi bi-check-circle"></i>
            </span>
            <div class="info-box-content mt-2">
              <span class="info-box-text text-muted fs-7">Selesai / Kembali</span>
              <span class="info-box-number fs-5"><?= $total_selesai ?> <small class="text-muted fs-7">Transaksi</small></span>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box border shadow-sm" style="border-radius: 10px;">
            <span class="info-box-icon text-bg-warning rounded-3 m-2 text-white">
              <i class="bi bi-cash-stack"></i>
            </span>
            <div class="info-box-content mt-2">
              <span class="info-box-text text-muted fs-7">Total Pendapatan (DP)</span>
              <span class="info-box-number fs-5">Rp <?= number_format($total_masuk, 0, ',', '.') ?></span>
            </div>
          </div>
        </div>
      </div>
      <div class="row mt-3">
        <div class="col-lg-7">
          <div class="card shadow-sm border-0 mb-4" style="border-radius: 10px;">
            <div class="card-header border-0 bg-transparent pt-3 pb-0">
              <h3 class="card-title fw-bold">Statistik Pendapatan Bulanan</h3>
            </div>
            <div class="card-body">
              <p class="text-center text-muted fs-7 mb-0">Periode: Jan - Jul 2026</p>
              <div id="revenue-chart"></div>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="card shadow-sm border-0 mb-4" style="border-radius: 10px;">
            <div class="card-header border-0 bg-transparent pt-3 pb-0">
              <h3 class="card-title fw-bold">Pesanan Terbaru</h3>
            </div>
            <div class="card-body p-0 mt-2">
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                  <thead class="table-light">
                    <tr>
                      <th class="ps-3 fs-7 text-muted">ID Trx</th>
                      <th class="fs-7 text-muted">Item & Penyewa</th>
                      <th class="text-center fs-7 text-muted">Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    // Ambil 4 transaksi terbaru dari database
                    $q_recent = mysqli_query($koneksi, "
                        SELECT t.*, p.nama_pelanggan, a.nama_alat 
                        FROM transaksi t
                        JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
                        JOIN alat a ON t.id_alat = a.id_alat
                        ORDER BY t.id_transaksi DESC LIMIT 4
                    ");

                    if (mysqli_num_rows($q_recent) > 0) {
                        while ($r = mysqli_fetch_assoc($q_recent)) {
                            if ($r['status_sewa'] == 'Selesai') {
                                $lbl = '<span class="badge text-bg-secondary" style="font-size: 11px;">Selesai</span>';
                            } else {
                                $lbl = '<span class="badge text-bg-success" style="font-size: 11px;">Aktif</span>';
                            }
                    ?>
                    <tr>
                      <td class="ps-3 fw-bold text-info fs-7">TRX-<?= $r['id_transaksi'] ?></td>
                      <td>
                        <span class="d-block fw-semibold fs-7"><?= $r['nama_alat'] ?></span>
                        <span class="text-muted" style="font-size: 11px;"><?= $r['nama_pelanggan'] ?></span>
                      </td>
                      <td class="text-center"><?= $lbl ?></td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="3" class="text-center py-3 text-muted fs-7">Belum ada transaksi sewa terbaru.</td></tr>';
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
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const options = {
      series: [{
        name: 'Sewa Tenda & Carrier',
        data: [11, 20, 28, 25, 33, 38, 50]
      }, {
        name: 'Aksesoris & Alat Masak',
        data: [5, 10, 15, 23, 18, 28, 31]
      }],
      chart: {
        height: 250,
        type: 'area',
        toolbar: { show: false },
        background: 'transparent'
      },
      colors: ['#0dcaf0', '#0d6efd'],
      dataLabels: { enabled: false },
      stroke: { curve: 'smooth', width: 3 },
      fill: {
        type: 'gradient',
        gradient: {
          shadeIntensity: 1,
          opacityFrom: 0.4,
          opacityTo: 0.05,
          stops: [0, 90, 100]
        }
      },
      xaxis: {
        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'],
        axisBorder: { show: false },
        axisTicks: { show: false },
        labels: { style: { colors: '#adb5bd' } }
      },
      yaxis: {
        tickAmount: 5,
        labels: { style: { colors: '#adb5bd' } }
      },
      grid: {
        borderColor: 'rgba(255, 255, 255, 0.1)',
        strokeDashArray: 4,
      },
      legend: {
        position: 'bottom', horizontalAlign: 'center', labels: { colors: '#adb5bd' }
      },
      theme: { mode: 'dark' } 
    };

    const chart = new ApexCharts(document.querySelector("#revenue-chart"), options);
    chart.render();
  });
</script>

<?php include 'footer.php'; ?>