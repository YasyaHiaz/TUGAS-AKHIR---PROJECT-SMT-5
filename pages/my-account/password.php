<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Password Manager - Fatimah Collection</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="sidebar">
    <div>
      <h2>My Account</h2>
      <a href="account.php" class="nav-link">Personal Information</a>
      <a href="orders.php" class="nav-link">My Orders</a>
      <a href="address.php" class="nav-link">Manage Address</a>
      <a href="payment.php" class="nav-link">Payment Method</a>
      <a href="password.php" class="nav-link active">Password Manager</a>
      <a href="logout.php" class="nav-link">Logout</a>
    </div>
  </div>

  <div class="content">
    <h1>Password Manager</h1>
    <form>
      <div class="form-group">
        <label>Password Lama</label>
        <input type="password">
      </div>
      <div class="form-group">
        <label>Password Baru</label>
        <input type="password">
      </div>
      <div class="form-group">
        <label>Konfirmasi Password Baru</label>
        <input type="password">
      </div>
      <button class="btn-primary">Ubah Password</button>
    </form>
  </div>

</body>
</html>
