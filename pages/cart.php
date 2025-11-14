<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shopping Cart | Fatimah Collection</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fdfdfd;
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
      margin-bottom: 20px;
    }

    .cart-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      padding: 20px 5%;
    }

    .cart-table {
      flex: 1 1 65%;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead {
      background-color: #fad3d8;
      color: #5e3d1d;
    }

    th, td {
      text-align: left;
      padding: 15px;
      font-size: 14px;
      border-bottom: 1px solid #eee;
    }

    td img {
      width: 70px;
      border-radius: 10px;
      margin-right: 10px;
      vertical-align: middle;
    }

    td .product-info {
      display: inline-block;
      vertical-align: middle;
    }

    td .product-info p {
      margin: 0;
      font-size: 13px;
      color: #666;
    }

    .quantity-control {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .quantity-control button {
      background-color: #e5e4e2;
      border: none;
      width: 30px;
      height: 30px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
    }

    .quantity-control input {
      width: 50px;
      text-align: center;
      border: 1px solid #ccc;
      border-radius: 6px;
      height: 30px;
    }

    .order-summary {
      flex: 1 1 25%;
      background-color: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      height: fit-content;
    }

    .order-summary h3 {
      border-bottom: 1px solid #e5e4e2;
      padding-bottom: 10px;
      color: #5e3d1d;
    }

    .summary-item {
      display: flex;
      justify-content: space-between;
      margin: 8px 0;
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
      margin-top: 10px;
      transition: 0.3s;
    }

    .checkout-btn:hover {
      background-color: #4a3017;
    }

    .coupon-section {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 20px;
      gap: 10px;
    }

    .coupon-section input {
      flex: 1;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .coupon-section button {
      background-color: #5e3d1d;
      color: #fff;
      border: none;
      padding: 10px 15px;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }

    .coupon-section button:hover {
      background-color: #4a3017;
    }

    .clear-cart {
      text-align: right;
      margin-top: 10px;
    }

    .clear-cart a {
      color: #5e3d1d;
      text-decoration: none;
      font-size: 13px;
    }

    .clear-cart a:hover {
      text-decoration: underline;
    }

    @media (max-width: 900px) {
      .cart-container {
        flex-direction: column;
        align-items: center;
      }
      .cart-table, .order-summary {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <h1>Shopping Cart</h1>
  <p class="breadcrumb">Home / Shopping Cart</p>

  <div class="cart-container">
    <div class="cart-table">
      <table>
        <thead>
          <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <img src="../uploads/abaya1.jpg" alt="Abaya Modern">
              <div class="product-info">
                <strong>Abaya Modern</strong>
                <p>Stok: 10</p>
              </div>
            </td>
            <td>Rp 350.000</td>
            <td>
              <div class="quantity-control">
                <button>-</button>
                <input type="text" value="1">
                <button>+</button>
              </div>
            </td>
            <td>Rp 350.000</td>
          </tr>

          <tr>
            <td>
              <img src="../uploads/hijab2.jpg" alt="Hijab Premium">
              <div class="product-info">
                <strong>Hijab Premium</strong>
                <p>Stok: 20</p>
              </div>
            </td>
            <td>Rp 120.000</td>
            <td>
              <div class="quantity-control">
                <button>-</button>
                <input type="text" value="2">
                <button>+</button>
              </div>
            </td>
            <td>Rp 240.000</td>
          </tr>
        </tbody>
      </table>

      <div class="coupon-section">
        <input type="text" placeholder="Coupon Code">
        <button>Apply Coupon</button>
      </div>
      <div class="clear-cart">
        <a href="#">Clear Shopping Cart</a>
      </div>
    </div>

    <div class="order-summary">
      <h3>Order Summary</h3>
      <div class="summary-item"><span>Items</span><span>2</span></div>
      <div class="summary-item"><span>Sub Total</span><span>Rp590.000</span></div>
      <div class="summary-item"><span>Shipping</span><span>Rp0</span></div>
      <div class="summary-item"><span>Taxes</span><span>Rp0</span></div>
      <div class="summary-item"><span>Coupon Discount</span><span>Rp0</span></div>
      <div class="summary-item summary-total"><span>Total</span><span>Rp590.000</span></div>
      <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>

  </div>
</body>
</html>
