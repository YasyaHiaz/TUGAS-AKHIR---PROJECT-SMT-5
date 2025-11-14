<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>My Orders - Fatimah Collection</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="sidebar">
    <div>
      <h2>My Account</h2>
      <a href="account.php" class="nav-link">Personal Information</a>
      <a href="orders.php" class="nav-link active">My Orders</a>
      <a href="address.php" class="nav-link">Manage Address</a>
      <a href="payment.php" class="nav-link">Payment Method</a>
      <a href="password.php" class="nav-link">Password Manager</a>
      <a href="logout.php" class="nav-link">Logout</a>
    </div>
  </div>

  <div class="content">
    <h1>My Orders</h1>
    <p>Daftar pesanan Anda akan tampil di sini.</p>
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
      <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Produk</th>
        <th>Status</th>
        <th>Total</th>
      </tr>
      <tr>
        <td>1</td>
        <td>23 Okt 2025</td>
        <td>Gamis Fatimah Elegant</td>
        <td><span style="color:green;">Selesai</span></td>
        <td>Rp 450.000</td>
      </tr>
    </table>
  </div>

</body>
</html>
