<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id'])) {
  header("Location: Sign_up.php");
  exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT w.id, w.date_added, p.name, p.price, p.image, p.stock 
        FROM wishlist w
        JOIN produk p ON w.produk_id = p.id
        WHERE w.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Wishlist - Fatimah Collection</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #e5e4e2;
      color: #5e3d1d;
      margin: 0;
      padding: 0;
    }

    header {
      text-align: center;
      padding: 50px 0 20px;
    }

    header h1 {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      color: #5e3d1d;
      margin-bottom: 5px;
    }

    header p {
      color: #6b4b3e;
      font-size: 15px;
    }

    table {
      width: 90%;
      margin: 30px auto;
      border-collapse: collapse;
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(94, 61, 29, 0.15);
      animation: fadeIn 1s ease-in-out;
    }

    thead {
      background-color: #fad3d8;
      text-align: left;
      color: #5e3d1d;
    }

    th, td {
      padding: 15px 20px;
      border-bottom: 1px solid #e5e4e2;
      vertical-align: middle;
    }

    tbody tr {
      animation: slideUp 0.8s ease forwards;
      opacity: 0;
    }

    tbody tr:nth-child(1) { animation-delay: 0.1s; }
    tbody tr:nth-child(2) { animation-delay: 0.2s; }
    tbody tr:nth-child(3) { animation-delay: 0.3s; }
    tbody tr:nth-child(4) { animation-delay: 0.4s; }
    tbody tr:nth-child(5) { animation-delay: 0.5s; }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideUp {
      to { opacity: 1; transform: translateY(0); }
      from { opacity: 0; transform: translateY(30px); }
    }

    .product-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .product-info img {
      width: 70px;
      height: 90px;
      object-fit: cover;
      border-radius: 8px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-info img:hover {
      transform: scale(1.05);
      box-shadow: 0 0 10px rgba(94, 61, 29, 0.2);
    }

    .product-name {
      font-weight: 600;
      color: #5e3d1d;
    }

    .in-stock {
      color: green;
      font-weight: 500;
    }

    .out-stock {
      color: red;
      font-weight: 500;
    }

    .btn-cart {
      background-color: #5e3d1d;
      color: #fff;
      border: none;
      padding: 8px 14px;
      border-radius: 6px;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn-cart:hover {
      background-color: #fad3d8;
      color: #5e3d1d;
    }

    .wishlist-actions {
      width: 90%;
      margin: 30px auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .wishlist-actions input {
      width: 250px;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      outline: none;
    }

    .btn-copy, .btn-clear {
      background-color: #5e3d1d;
      color: #fff;
      border: none;
      padding: 8px 16px;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn-copy:hover, .btn-clear:hover {
      background-color: #fad3d8;
      color: #5e3d1d;
    }

    .footer-info {
      margin-top: 40px;
      padding: 30px 10%;
      background-color: #fff;
      border-top: 1px solid #e5e4e2;
      display: flex;
      justify-content: space-around;
      text-align: center;
      color: #5e3d1d;
      font-size: 14px;
    }

    .footer-info i {
      font-size: 22px;
      margin-bottom: 8px;
      display: block;
      color: #5e3d1d;
    }

  </style>
</head>
<body>

  <header>
    <h1>Wishlist</h1>
    <p>Home / Wishlist</p>
  </header>

  <table>
    <thead>
      <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Date Added</th>
        <th>Stock Status</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td>
          <div class="product-info">
            <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
            <div class="product-name"><?= htmlspecialchars($row['name']) ?></div>
          </div>
        </td>
        <td>Rp<?= number_format($row['price'], 0, ',', '.') ?></td>
        <td><?= date('d M Y', strtotime($row['date_added'])) ?></td>
        <td>
          <span class="<?= $row['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
            <?= $row['stock'] > 0 ? 'In stock' : 'Out of stock' ?>
          </span>
        </td>
        <td>
          <form action="wishlist_remove.php" method="POST">
            <input type="hidden" name="wishlist_id" value="<?= $row['id'] ?>">
            <button class="btn-cart" type="submit">Remove</button>
          </form>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <div class="wishlist-actions">
    <div>
      <input type="text" placeholder="Wishlist link..." value="https://fatimahcollection.com/wishlist?id=<?= $user_id ?>">
      <button class="btn-copy">Copy</button>
    </div>
    <form action="wishlist_clear.php" method="POST">
      <button class="btn-clear" type="submit">Clear Wishlist</button>
    </form>
  </div>

  <div class="footer-info">
    <div>
      <i class="bi bi-truck"></i>
      <strong>Pengiriman Gratis</strong><br>
      Free shipping for order above $75
    </div>
    <div>
      <i class="bi bi-credit-card"></i>
      <strong>Pembayaran Fleksibel</strong><br>
      Multiple secure payment options
    </div>
    <div>
      <i class="bi bi-headset"></i>
      <strong>Dukungan 24x7</strong><br>
      We support online all days
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.js"></script>
</body>
</html>
