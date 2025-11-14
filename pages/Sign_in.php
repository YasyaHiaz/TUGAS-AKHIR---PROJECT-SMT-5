
<?php include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - Fatimah Collection</title>
  <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>
  <div class="auth-container">
    <div class="auth-left">
      <h1>Selamat Datang Kembali 💕</h1>
      <p>Masuk dan lanjutkan belanja koleksi busana terbaik dari <span>Fatimah Collection</span>.</p>
      <a href="Sign_up.php" class="switch-btn">Belum punya akun? Daftar</a>
    </div>

    <div class="auth-right">
      <h2>Masuk ke Akun</h2>
      <form action="handler.php?action=signin" method="POST" class="auth-form">
        <input type="email" name="email" placeholder="Alamat email" required>
        <input type="password" name="password" placeholder="Kata sandi" required>
        <button type="submit">Masuk</button>
      </form>

      <div class="auth-alt">
        <p>Atau masuk dengan</p>
        <div class="social-login">
          <button class="google">Google</button>
          <button class="apple">Apple</button>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
