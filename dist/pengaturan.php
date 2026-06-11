<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<!--begin::App Main-->
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Pengaturan Sistem</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pengaturan</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        
        <!-- Kolom Kiri: Pengaturan Toko -->
        <div class="col-md-6">
          <div class="card card-outline card-primary mb-4">
            <div class="card-header">
              <h3 class="card-title">Informasi Toko</h3>
            </div>
            <form>
              <div class="card-body">
                <div class="mb-3">
                  <label for="namaToko" class="form-label">Nama Toko</label>
                  <input type="text" class="form-control" id="namaToko" value="MountainGear Rental" required>
                </div>
                <div class="mb-3">
                  <label for="kontakToko" class="form-label">Nomor WhatsApp Admin</label>
                  <input type="text" class="form-control" id="kontakToko" value="0812-9988-7766" required>
                </div>
                <div class="mb-3">
                  <label for="alamatToko" class="form-label">Alamat Lengkap</label>
                  <textarea class="form-control" id="alamatToko" rows="3">Jl. Mapala No. 10, Surabaya, Jawa Timur</textarea>
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Kolom Kanan: Aturan Sewa & Akun -->
        <div class="col-md-6">
          
          <!-- Aturan Sewa -->
          <div class="card card-outline card-warning mb-4">
            <div class="card-header">
              <h3 class="card-title">Aturan Rental</h3>
            </div>
            <form>
              <div class="card-body">
                <div class="mb-3">
                  <label for="denda" class="form-label">Denda Keterlambatan (Per Hari)</label>
                  <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control" id="denda" value="20000" required>
                  </div>
                  <div class="form-text">Berlaku kelipatan jika lewat dari jam pengembalian.</div>
                </div>
                <div class="mb-3">
                  <label for="dpMin" class="form-label">Minimal DP (%)</label>
                  <div class="input-group">
                    <input type="number" class="form-control" id="dpMin" value="50" required>
                    <span class="input-group-text">%</span>
                  </div>
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-warning text-dark fw-bold">Update Aturan</button>
              </div>
            </form>
          </div>

          <!-- Keamanan Akun -->
          <div class="card card-outline card-danger">
            <div class="card-header">
              <h3 class="card-title">Keamanan Akun</h3>
            </div>
            <form>
              <div class="card-body">
                <div class="mb-3">
                  <label for="oldPassword" class="form-label">Password Lama</label>
                  <input type="password" class="form-control" id="oldPassword" placeholder="Masukkan password lama">
                </div>
                <div class="mb-3">
                  <label for="newPassword" class="form-label">Password Baru</label>
                  <input type="password" class="form-control" id="newPassword" placeholder="Masukkan password baru">
                </div>
              </div>
              <div class="card-footer d-flex justify-content-end">
                <button type="submit" class="btn btn-danger">Ubah Password</button>
              </div>
            </form>
          </div>

        </div>

      </div>
    </div>
  </div>
  <!--end::App Content-->
</main>
<!--end::App Main-->

<?php include 'footer.php'; ?>