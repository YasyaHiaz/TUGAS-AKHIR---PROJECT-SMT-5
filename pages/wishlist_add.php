<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id'])) {
  header("Location: Sign_up.php");
  exit;
}

if (isset($_POST['product_id'])) {
  $user_id = $_SESSION['user_id'];
  $product_id = intval($_POST['product_id']);

  // Cek apakah sudah ada di wishlist
  $check = $conn->prepare("SELECT * FROM wishlist WHERE user_id=? AND produk_id=?");
  $check->bind_param("ii", $user_id, $product_id);
  $check->execute();
  $result = $check->get_result();

  if ($result->num_rows == 0) {
    // Tambahkan ke wishlist
    $insert = $conn->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
    $insert->bind_param("ii", $user_id, $produk_id);
    $insert->execute();
  }

  header("Location: wishlist.php");
  exit;
}
?>
