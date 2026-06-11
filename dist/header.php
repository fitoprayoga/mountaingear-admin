<?php
// Session start harus diletakkan di baris paling atas sebelum ada output HTML apapun
session_start();

// Cek apakah user sudah login, jika belum lempar ke halaman login
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    header("Location: login.php");
    exit;
}

// Masukkan file koneksi agar halaman lain yang pakai header ini langsung terkoneksi ke DB
include 'koneksi.php';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>MountainGear | Admin Dashboard</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />

    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" crossorigin="anonymous"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous"/>
    <link rel="stylesheet" href="./css/adminlte.css" />
  </head>
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img src="./assets/img/user2-160x160.jpg" class="user-image rounded-circle shadow" alt="User Image" />
                <!-- Menampilkan Nama dari Database -->
                <span class="d-none d-md-inline"><?= $_SESSION['nama_lengkap']; ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-bg-primary">
                  <img src="./assets/img/user2-160x160.jpg" class="rounded-circle shadow" alt="User Image" />
                  <p>
                    <!-- Menampilkan Nama dan NPM -->
                    <?= $_SESSION['nama_lengkap']; ?> - <?= $_SESSION['npm']; ?>
                    <small>Administrator MountainGear</small>
                  </p>
                </li>
                <li class="user-footer">
                  <a href="#" class="btn btn-outline-secondary">Profil</a>
                  <!-- Tombol Logout -->
                  <a href="logout.php" class="btn btn-outline-danger float-end">Keluar</a>
                </li>
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
        </div>
      </nav>
      <!--end::Header-->