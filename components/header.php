<!-- Header Promo Bar -->
<div class="promo-bar text-center py-2" style="background-color:#fad3d8; font-size:14px;">
  <span class="promo-text">
    Sign up and <b>GET 25% OFF</b> for your first order. 
    <a href="Sign_up.php" class="promo-link fw-semibold">Sign up now</a>
  </span>
</div>

<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand fw-bold" href="#" style="font-family:'Playfair Display', serif; color:#5e3d1d;">
      FATIMAH<br><small class="fw-normal" style="font-size:12px; letter-spacing:3px;">COLLECTION</small>
    </a>

    <!-- Toggle for Mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navigation Menu -->
    <div class="collapse navbar-collapse justify-content-center" id="mainNav">
      <ul class="navbar-nav">
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="home.php">Home</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="shop.php">Shop</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="#">Women</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="#">Men</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="#">Accessories</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="aboutus.php">About Us</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="contact.php">Contact Us</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="#">Blog</a></li>
      </ul>
    </div>

    <!-- Icons -->
    <div class="d-flex align-items-center gap-3">
      <a href="#" class="icon-link"><i class="bi bi-search fs-5"></i></a>
      <a href="#" class="icon-link"><i class="bi bi-heart fs-5"></i></a>
      <a href="cart.php" class="icon-link position-relative">
        <i class="bi bi-cart3 fs-5"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark text-white" style="font-size:10px;">2</span>
      </a>
      <a href="my-account/account.php" class="icon-link"><i class="bi bi-person fs-5"></i></a>
    </div>
  </div>
</nav>

<!-- Custom Styles -->
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background-color: #fff;
  }

  /* ===== PROMO BAR ANIMATION ===== */
  .promo-bar {
    overflow: hidden;
    color: #5e3d1d;
  }

  .promo-text {
    display: inline-block;
    animation: fadeSlideIn 1.2s ease forwards;
  }

  @keyframes fadeSlideIn {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Promo link pulse */
  .promo-link {
    color: #5e3d1d;
    text-decoration: underline;
    transition: all 0.3s ease;
    animation: pulse 2.5s infinite ease-in-out;
  }

  .promo-link:hover {
    color: #fff;
    background-color: #5e3d1d;
    border-radius: 4px;
    padding: 2px 6px;
  }

  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.6; }
  }

  /* ===== NAVBAR HOVER EFFECTS ===== */
  .nav-link {
    color: #5e3d1d !important;
    position: relative;
    transition: all 0.3s ease;
  }

  .nav-link::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    left: 0;
    bottom: -4px;
    background-color: #fad3d8;
    transition: width 0.3s ease;
  }

  .nav-link:hover::after {
    width: 100%;
  }

  .nav-link:hover {
    color: #fad3d8 !important;
    text-shadow: 0 0 5px rgba(250, 211, 216, 0.5);
  }

  .icon-link {
    color: #5e3d1d;
    transition: all 0.3s ease;
  }

  .icon-link:hover {
    color: #fad3d8;
    transform: scale(1.15);
  }

  .navbar {
    box-shadow: 0 2px 6px rgba(94, 61, 29, 0.1);
  }
</style>

<!-- Google Fonts & Bootstrap -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
