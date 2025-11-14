<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout - Fatimah Collection</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f6f5f3;
      margin: 0;
      padding: 0;
      color: #333;
    }

    .checkout-container {
      max-width: 400px;
      margin: 120px auto;
      background: white;
      border-radius: 15px;
      padding: 30px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    h2 {
      margin-bottom: 20px;
    }

    .checkout-btn {
      background-color: #8b5e3c;
      color: white;
      border: none;
      padding: 12px 25px;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }

    .checkout-btn:hover {
      background-color: #6f4b2b;
    }

    /* --- Popup Styling --- */
    .popup {
      display: none;
      position: fixed;
      z-index: 999;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
    }

    .popup-content {
      background: #fff;
      padding: 30px 40px;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
      animation: fadeIn 0.3s ease-in-out;
    }

    .popup-content h2 {
      color: #4CAF50;
      margin-bottom: 10px;
    }

    .popup-content button {
      background: #4CAF50;
      border: none;
      color: white;
      padding: 10px 25px;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 15px;
      transition: 0.3s;
    }

    .popup-content button:hover {
      background: #43a047;
    }

    @keyframes fadeIn {
      from { transform: scale(0.9); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
  </style>
</head>
<body>

  <div class="checkout-container">
    <h2>Ringkasan Pembelian</h2>
    <p>Total Pembayaran: <b>Rp309.500</b></p>
    <button class="checkout-btn" id="checkoutBtn">Proceed to Checkout</button>
  </div>

  <!-- Popup Pembayaran Berhasil -->
  <div class="popup" id="popupSuccess">
    <div class="popup-content">
      <h2>Pembayaran Berhasil 🎉</h2>
      <p>Terima kasih telah berbelanja di <b>Fatimah Collection</b>.<br>Pesanan kamu sedang diproses.</p>
      <button id="okBtn">OK</button>
    </div>
  </div>

  <script>
    // Ambil elemen
    const checkoutBtn = document.getElementById('checkoutBtn');
    const popup = document.getElementById('popupSuccess');
    const okBtn = document.getElementById('okBtn');

    // Saat tombol checkout ditekan
    checkoutBtn.addEventListener('click', () => {
      popup.style.display = 'flex'; // tampilkan popup
    });

    // Saat tombol OK ditekan
    okBtn.addEventListener('click', () => {
      popup.style.display = 'none';
      // Redirect ke halaman lain jika mau
      window.location.href = "home.php"; // ubah ke halaman tujuanmu
    });
  </script>

</body>
</html>
