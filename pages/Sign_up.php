<?php include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buat Akun - Fatimah Collection</title>
  <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>
  <div class="auth-container">
    <div class="auth-left">
      <h1>Selamat Datang di <span>Fatimah Collection</span></h1>
      <p>Tampil anggun dan elegan dengan koleksi busana muslim terbaik kami 🌸</p>
      <a href="Sign_in.php" class="switch-btn">Sudah punya akun? Masuk</a>
    </div>

    <div class="auth-right">
      <h2>Buat Akun Baru</h2>
      <form action="handler.php?action=signup" method="POST" class="auth-form">
        <input type="text" name="first_name" placeholder="Nama depan" required>
        <input type="text" name="last_name" placeholder="Nama belakang" required>
        <input type="email" name="email" placeholder="Alamat email" required>
        <input type="password" name="password" placeholder="Kata sandi" required>
        <button type="submit">Daftar Sekarang</button>
      </form>

      <div class="auth-alt">
        <p>Atau daftar dengan</p>
        <div class="social-login">
          <button class="google">Google</button>
          <button class="apple">Apple</button>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
