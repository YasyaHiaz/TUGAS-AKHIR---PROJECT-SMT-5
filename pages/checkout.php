<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout | Fatimah Collection</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      padding: 0;
      color: #333;
    }

    h1 {
      text-align: center;
      margin-top: 30px;
      font-weight: 600;
      color: #2d2d2d;
    }

    .breadcrumb {
      text-align: center;
      font-size: 14px;
      color: #666;
      margin-bottom: 30px;
    }

    .checkout-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 40px;
      padding: 20px 5%;
    }

    /* Form bagian kiri */
    .checkout-form {
      flex: 1 1 55%;
      background-color: #fff;
      padding: 25px 30px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .form-group {
      margin-bottom: 18px;
    }

    label {
      display: block;
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 6px;
      color: #5e3d1d;
    }

    input[type="text"],
    input[type="email"] {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .name-fields {
      display: flex;
      gap: 15px;
    }

    .name-fields .form-group {
      flex: 1;
    }

    /* Ringkasan order kanan */
    .order-summary {
      flex: 1 1 30%;
      background-color: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      height: fit-content;
    }

    .payment-method {
      margin-bottom: 20px;
    }

    .payment-method h3 {
      font-size: 15px;
      border-bottom: 1px solid #e5e4e2;
      padding-bottom: 8px;
      margin-bottom: 12px;
      color: #5e3d1d;
    }

    select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      margin-bottom: 10px;
    }

    .summary-item {
      display: flex;
      justify-content: space-between;
      margin: 6px 0;
      font-size: 14px;
    }

    .summary-total {
      border-top: 1px solid #ccc;
      margin-top: 10px;
      padding-top: 10px;
      font-weight: 600;
    }

    .checkout-btn {
      display: block;
      width: 100%;
      background-color: #5e3d1d;
      color: #fff;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-size: 15px;
      cursor: pointer;
      margin-top: 15px;
      transition: 0.3s;
    }

    .checkout-btn:hover {
      background-color: #4a3017;
    }

    /* ===== POPUP ===== */
    .popup {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
      z-index: 999;
    }

    .popup-content {
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      animation: fadeIn 0.3s ease;
    }

    .popup-content h2 {
      color: #4CAF50;
      margin-bottom: 10px;
    }

    .popup-content button {
      margin-top: 15px;
      background: #4CAF50;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 15px;
    }

    .popup-content button:hover {
      background: #3e8e41;
    }

    @keyframes fadeIn {
      from { transform: scale(0.9); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }

    @media (max-width: 900px) {
      .checkout-container {
        flex-direction: column;
      }
      .checkout-form, .order-summary {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <h1>Checkout</h1>
  <p class="breadcrumb">Home / Shopping Cart / Checkout</p>

  <div class="checkout-container">
    <!-- Form Pengiriman -->
    <div class="checkout-form">
      <div class="name-fields">
        <div class="form-group">
          <label>First Name *</label>
          <input type="text" id="fname" placeholder="Nama depan" required>
        </div>
        <div class="form-group">
          <label>Last Name *</label>
          <input type="text" id="lname" placeholder="Nama belakang" required>
        </div>
      </div>

      <div class="form-group">
        <label>Alamat Pengirim *</label>
        <input type="text" id="address" placeholder="Masukkan alamat lengkap" required>
      </div>

      <div class="form-group">
        <label>Nomor HP *</label>
        <input type="text" id="phone" placeholder="08xxxxxxxxxx" required>
      </div>

      <div class="form-group">
        <label>Email *</label>
        <input type="email" id="email" placeholder="example@gmail.com" required>
      </div>
    </div>

    <!-- Ringkasan Order -->
    <div class="order-summary">
      <div class="payment-method">
        <h3>Metode Pembayaran</h3>
        <select id="payment" required>
          <option value="">Pilih metode pembayaran</option>
          <option>Transfer Bank</option>
          <option>COD (Bayar di Tempat)</option>
          <option>QRIS</option>
        </select>
      </div>

      <h3>Order Summary</h3>
      <div class="summary-item"><span>Items</span><span>7</span></div>
      <div class="summary-item"><span>Sub Total</span><span>Rp324.500</span></div>
      <div class="summary-item"><span>Shipping</span><span>Rp0</span></div>
      <div class="summary-item"><span>Taxes</span><span>Rp0</span></div>
      <div class="summary-item"><span>Coupon Discount</span><span>Rp15.000</span></div>
      <div class="summary-item summary-total"><span>Total</span><span>Rp309.500</span></div>

      <button id="checkoutBtn" class="checkout-btn">Proceed to Checkout</button>
    </div>
  </div>

  <!-- POPUP SUKSES -->
  <div id="popupSuccess" class="popup">
    <div class="popup-content">
      <h2>Pembayaran Berhasil 🎉</h2>
      <p>Terima kasih telah berbelanja di <b>Fatimah Collection</b>.<br>Pesananmu sedang diproses.</p>
      <button onclick="closePopup()">OK</button>
    </div>
  </div>

  <script>
    const btn = document.getElementById('checkoutBtn');
    const popup = document.getElementById('popupSuccess');

    btn.addEventListener('click', function (e) {
      e.preventDefault();

      // ambil input form
      const fname = document.getElementById('fname').value.trim();
      const lname = document.getElementById('lname').value.trim();
      const address = document.getElementById('address').value.trim();
      const phone = document.getElementById('phone').value.trim();
      const email = document.getElementById('email').value.trim();
      const payment = document.getElementById('payment').value;

      if (fname && lname && address && phone && email && payment) {
        popup.style.display = 'flex'; // tampilkan popup sukses
      } else {
        alert('Harap isi semua data dan pilih metode pembayaran.');
      }
    });

    function closePopup() {
      popup.style.display = 'none';
      // opsional: redirect ke halaman lain
      window.location.href = 'home.php';
    }
  </script>
</body>
</html>
