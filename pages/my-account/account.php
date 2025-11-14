
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>My Account - Fatimah Collection</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <div class="sidebar">
  <div>
    <div class="sidebar-header">
      <img src="../../assets/img/licensed-image.png" alt="User Profile">
      <h2>My Account</h2>
    </div>
    <a href="account.php" class="nav-link active">Personal Information</a>
    <a href="orders.php" class="nav-link">My Orders</a>
    <a href="address.php" class="nav-link">Manage Address</a>
    <a href="payment.php" class="nav-link">Payment Method</a>
    <a href="password.php" class="nav-link">Password Manager</a>
    <a href="logout.php" class="nav-link">Logout</a>
  </div>
</div>


  <div class="content">
    <h1>Personal Information</h1>
    <form>
      <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" placeholder="Masukkan nama lengkap">
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" placeholder="Masukkan email">
      </div>
      <div class="form-group">
        <label>Nomor Telepon</label>
        <input type="text" placeholder="Masukkan nomor telepon">
      </div>
      <button class="btn-primary" type="submit">Simpan Perubahan</button>
    </form>
  </div>

</body>
</html>

