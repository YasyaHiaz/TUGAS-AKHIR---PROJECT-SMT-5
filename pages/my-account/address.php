<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Manage Address - Fatimah Collection</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="sidebar">
    <div>
      <h2>My Account</h2>
      <a href="account.php" class="nav-link">Personal Information</a>
      <a href="orders.php" class="nav-link">My Orders</a>
      <a href="address.php" class="nav-link active">Manage Address</a>
      <a href="payment.php" class="nav-link">Payment Method</a>
      <a href="password.php" class="nav-link">Password Manager</a>
      <a href="logout.php" class="nav-link">Logout</a>
    </div>
  </div>

  <div class="content">
    <h1>Manage Address</h1>
    <form>
      <div class="form-group">
        <label>Alamat Lengkap</label>
        <textarea rows="3" placeholder="Masukkan alamat lengkap"></textarea>
      </div>
      <div class="form-group">
        <label>Kota</label>
        <input type="text" placeholder="Masukkan kota">
      </div>
      <div class="form-group">
        <label>Kode Pos</label>
        <input type="text" placeholder="Masukkan kode pos">
      </div>
      <button class="btn-primary" type="submit">Simpan Alamat</button>
    </form>
  </div>

</body>
</html>
