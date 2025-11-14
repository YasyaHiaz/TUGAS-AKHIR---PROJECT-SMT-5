<?php
include '../config/koneksi.php'; // koneksi MySQLi

$id = $_GET['id'] ?? null;
$produk = null;

if ($id) {
  // gunakan prepared statement MySQLi
  $stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id = ?");
  mysqli_stmt_bind_param($stmt, "i", $id);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $produk = mysqli_fetch_assoc($result);
  mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Produk - Fatimah Collection</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background-color: #E5E4E2;
      color: #5E3D1D;
    }

    header {
      background-color: #FAD3D8;
      padding: 20px 60px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    header h1 {
      font-family: 'Playfair Display', serif;
      font-size: 24px;
      margin: 0;
    }

    nav a {
      margin: 0 15px;
      text-decoration: none;
      color: #5E3D1D;
      font-weight: 500;
    }

    nav a:hover {
      text-decoration: underline;
    }

    .breadcrumb {
      background-color: #fff;
      padding: 15px 60px;
      font-size: 14px;
    }

    .breadcrumb a {
      color: #5E3D1D;
      text-decoration: none;
    }

    .breadcrumb a:hover {
      text-decoration: underline;
    }

    .product-container {
      display: flex;
      gap: 50px;
      padding: 40px 60px;
      background-color: #fff;
    }

    .product-images {
      flex: 1;
    }

    .product-images img.main-image {
      width: 100%;
      border-radius: 12px;
    }

    .thumbnails {
      display: flex;
      gap: 10px;
      margin-top: 10px;
    }

    .thumbnails img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 10px;
      cursor: pointer;
      border: 2px solid transparent;
    }

    .thumbnails img:hover {
      border: 2px solid #5E3D1D;
    }

    .product-info {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .product-info h2 {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      margin-bottom: 10px;
    }

    .price {
      font-size: 22px;
      font-weight: bold;
      margin-bottom: 15px;
    }

    .options label {
      display: block;
      margin: 10px 0 5px;
      font-weight: 500;
    }

    select {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 8px;
      width: 150px;
    }

    .actions {
      margin-top: 25px;
      display: flex;
      gap: 15px;
    }

    button {
      background-color: #5E3D1D;
      color: #fff;
      border: none;
      padding: 12px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
    }

    .btn-wishlist {
  background-color: #fad3d8;
  color: #5e3d1d;
  border: none;
  padding: 10px 18px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s ease;
}

.btn-wishlist:hover {
  background-color: #5e3d1d;
  color: #fff;
}


    button:hover {
      background-color: #7a5730;
    }

    .tabs {
      padding: 40px 60px;
      background-color: #fff;
      margin-top: 20px;
    }

    .tab-buttons {
      display: flex;
      gap: 20px;
      margin-bottom: 20px;
    }

    .tab-buttons button {
      background-color: #FAD3D8;
      color: #5E3D1D;
    }

    .tab-buttons button.active {
      background-color: #5E3D1D;
      color: #fff;
    }

    .tab-content {
      display: none;
    }

    .tab-content.active {
      display: block;
    }

    .related {
      padding: 40px 60px;
      background-color: #fff;
      margin-top: 20px;
    }

    .related h3 {
      font-family: 'Playfair Display', serif;
      margin-bottom: 20px;
    }

    .related-products {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }

    .related-item {
      background-color: #FAD3D8;
      padding: 15px;
      border-radius: 12px;
      text-align: center;
    }

    .related-item img {
      width: 100%;
      border-radius: 10px;
    }

    footer {
      background-color: #5E3D1D;
      color: #fff;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Fatimah Collection</h1>
    <nav>
      <a href="index.html">Home</a>
      <a href="shop.html">Shop</a>
      <a href="#">About</a>
      <a href="#">Contact</a>
    </nav>
  </header>

  <div class="breadcrumb">
    <a href="index.html">Home</a> / <a href="shop.html">Shop</a> / Detail Produk
  </div>

  <section class="product-container">
    <div class="product-images">
      <img src="img/product1.jpg" alt="Main Product" class="main-image" id="mainImage">
      <div class="thumbnails">
        <img src="img/product1.jpg" alt="thumb1" onclick="changeImage(this)">
        <img src="img/product2.jpg" alt="thumb2" onclick="changeImage(this)">
        <img src="img/product3.jpg" alt="thumb3" onclick="changeImage(this)">
      </div>
    </div>

    <div class="product-info">
      <div>
        <h2>Gamis Premium Fatimah</h2>
        <p class="price">Rp 499.000</p>
        <p>Gamis elegan berbahan premium cocok untuk acara formal dan non-formal.</p>

        <div class="options">
          <label>Warna:</label>
          <select>
            <option>Cream</option>
            <option>Pink</option>
            <option>Coklat</option>
          </select>

          <label>Ukuran:</label>
          <select>
            <option>S</option>
            <option>M</option>
            <option>L</option>
            <option>XL</option>
          </select>
        </div>

        

        <div class="actions">
          <button>Tambah ke Keranjang</button>
          <button>Beli Sekarang</button>
          <form action="wishlist_add.php" method="POST">
  <input type="hidden" name="produk_id" value="<?= $produk['id'] ?>">
  <button type="submit" class="btn-wishlist">Tambahkan ke Wishlist</button>
</form>

        </form>
          
        </div>
      </div>
    </div>
  </section>

  <section class="tabs">
    <div class="tab-buttons">
      <button class="active" onclick="openTab(event, 'desc')">Deskripsi</button>
      <button onclick="openTab(event, 'info')">Informasi Tambahan</button>
      <button onclick="openTab(event, 'review')">Ulasan</button>
    </div>

    <div id="desc" class="tab-content active">
      <p>Gamis Fatimah Collection dibuat dari bahan katun Jepang premium yang lembut, adem, dan tidak mudah kusut. Desain modern dengan potongan modest yang anggun.</p>
    </div>

    <div id="info" class="tab-content">
      <p>Bahan: Katun Jepang<br>Berat: 500g<br>Negara asal: Indonesia</p>
    </div>

    <div id="review" class="tab-content">
      <p>⭐️⭐️⭐️⭐️☆ (4.7/5) – Berdasarkan 120 ulasan pelanggan.</p>
    </div>
  </section>

  <section class="related">
    <h3>Produk Terkait</h3>
    <div class="related-products">
      <div class="related-item">
        <img src="img/product2.jpg" alt="produk terkait 1">
        <p>Gamis Casual Modern</p>
        <p><strong>Rp 399.000</strong></p>
      </div>
      <div class="related-item">
        <img src="img/product3.jpg" alt="produk terkait 2">
        <p>Abaya Syar’i</p>
        <p><strong>Rp 449.000</strong></p>
      </div>
      <div class="related-item">
        <img src="img/product4.jpg" alt="produk terkait 3">
        <p>Dress Muslimah</p>
        <p><strong>Rp 429.000</strong></p>
      </div>
    </div>
  </section>

  <footer>
    <p>© 2025 Fatimah Collection. All rights reserved.</p>
  </footer>

  <script>
    function changeImage(element) {
      document.getElementById("mainImage").src = element.src;
    }

    function openTab(evt, tabId) {
      const tabs = document.querySelectorAll(".tab-content");
      const buttons = document.querySelectorAll(".tab-buttons button");

      tabs.forEach(tab => tab.classList.remove("active"));
      buttons.forEach(btn => btn.classList.remove("active"));

      document.getElementById(tabId).classList.add("active");
      evt.currentTarget.classList.add("active");
    }
  </script>
</body>
</html>
