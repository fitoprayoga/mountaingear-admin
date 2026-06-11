<?php
session_start();
include 'koneksi.php';

// Jika sudah login, tendang langsung ke dashboard
if (isset($_SESSION['status_login']) && $_SESSION['status_login'] == true) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['btn_login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Enkripsi MD5 sederhana

    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['status_login'] = true;
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
        $_SESSION['npm'] = $data['npm'];
        
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Login | MountainGear Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="./css/adminlte.css" />
  </head>
  <body class="login-page bg-body-secondary">
    <div class="login-box">
      <div class="login-logo">
        <a href="#"><b>Mountain</b>Gear</a>
      </div>
      <div class="card shadow">
        <div class="card-body login-card-body">
          <p class="login-box-msg">Silakan login untuk masuk ke Command Center</p>
          
          <?php if(isset($error)): ?>
            <div class="alert alert-danger text-center py-2" role="alert">
              <?= $error ?>
            </div>
          <?php endif; ?>

          <form action="" method="post">
            <div class="input-group mb-3">
              <input type="text" name="username" class="form-control" placeholder="Username" required />
              <div class="input-group-text"><i class="bi bi-person"></i></div>
            </div>
            <div class="input-group mb-3">
              <input type="password" name="password" class="form-control" placeholder="Password" required />
              <div class="input-group-text"><i class="bi bi-lock-fill"></i></div>
            </div>
            <div class="row">
              <div class="col-12">
                <button type="submit" name="btn_login" class="btn btn-primary w-100">Sign In</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </body>
</html>