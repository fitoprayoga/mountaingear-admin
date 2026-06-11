<?php
  // Mendapatkan nama file yang sedang dibuka saat ini (misal: rental_baru.php)
  $current_page = basename($_SERVER['PHP_SELF']);
?>

<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!--begin::Sidebar Brand-->
  <div class="sidebar-brand">
    <a href="./index.php" class="brand-link">
      <!-- Icon Gunung Modern -->
      <svg class="text-info ms-3 me-2" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="m8 3 4 8 5-5 5 15H2L8 3z"/>
      </svg>
      <span class="brand-text fw-bold">Mountain<span class="fw-light">Gear</span></span>
    </a>
  </div>
  <!--end::Sidebar Brand-->

  <!--begin::Sidebar Wrapper-->
  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <!--begin::Sidebar Menu-->
      <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        role="navigation"
        data-accordion="false"
      >
        <!-- UTAMA SECTION -->
        <li class="nav-header mt-2 text-uppercase text-secondary fs-7">Utama</li>
        <li class="nav-item">
          <a href="index.php" class="nav-link <?= ($current_page == 'index.php') ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-speedometer2 text-info"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- TRANSAKSI SECTION -->
        <li class="nav-header mt-3 text-uppercase text-secondary fs-7">Transaksi</li>
        <li class="nav-item">
          <a href="rental_baru.php" class="nav-link <?= ($current_page == 'rental_baru.php') ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-cart-plus text-success"></i>
            <p>Rental Baru</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="status_sewa.php" class="nav-link <?= ($current_page == 'status_sewa.php') ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-arrow-left-right text-warning"></i>
            <p>Status Sewa & Kembali <span class="nav-badge badge text-bg-danger me-3"></span></p>
          </a>
        </li>

        <!-- INVENTARIS & DATA SECTION -->
        <li class="nav-header mt-3 text-uppercase text-secondary fs-7">Inventaris & Data</li>
        <li class="nav-item">
          <a href="katalog_alat.php" class="nav-link <?= ($current_page == 'katalog_alat.php') ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-box-seam"></i>
            <p>Katalog Alat</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="data_pelanggan.php" class="nav-link <?= ($current_page == 'data_pelanggan.php') ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-people"></i>
            <p>Data Pelanggan</p>
          </a>
        </li>

        <!-- SISTEM SECTION -->
        <li class="nav-header mt-3 text-uppercase text-secondary fs-7">Sistem</li>
        <li class="nav-item">
          <a href="pengaturan.php" class="nav-link <?= ($current_page == 'pengaturan.php') ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-gear text-secondary"></i>
            <p>Pengaturan</p>
          </a>
        </li>
      </ul>
      <!--end::Sidebar Menu-->
    </nav>
  </div>
  <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->