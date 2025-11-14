<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us | Fatimah Collection</title>
  <style>
    /* RESET */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Poppins", sans-serif;
      color: #3a2d1d;
      background-color: #fff;
      line-height: 1.6;
    }

    /* HEADER */
    header {
      width: 100%;
      background-color: #fdf9f8;
      border-bottom: 1px solid #e5e4e2;
      padding: 15px 0;
      text-align: center;
    }

    header h1 {
      font-size: 22px;
      font-weight: 600;
      color: #5e3d1d;
    }

    header nav a {
      text-decoration: none;
      color: #5e3d1d;
      margin: 0 15px;
      font-size: 15px;
      transition: color 0.3s;
    }

    header nav a:hover {
      color: #d49a89;
    }

    /* SECTION - HERO TITLE */
    .page-header {
      text-align: center;
      padding: 60px 20px 30px;
      background-color: #f8f7f6;
    }

    .page-header h2 {
      font-size: 26px;
      margin-bottom: 10px;
    }

    .page-header p {
      font-size: 14px;
      color: #8a7c6d;
    }

    /* ABOUT SECTION */
    .about {
      text-align: center;
      padding: 60px 20px;
      max-width: 1000px;
      margin: 0 auto;
    }

    .about h3 {
      font-size: 22px;
      font-weight: 600;
      color: #5e3d1d;
      margin-bottom: 10px;
    }

    .about p {
      color: #7a6b5e;
      font-size: 15px;
      margin-bottom: 20px;
    }

    .about img.logo {
      width: 180px;
      margin: 20px 0;
    }

    /* IMAGE GRID */
    .image-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 15px;
      margin-top: 40px;
    }

    .image-grid div {
      background-color: #e5e4e2;
      height: 180px;
      border-radius: 8px;
    }

    .image-grid div:nth-child(1) {
      grid-row: span 2;
    }

    /* PRODUCT QUALITY SECTION */
    .quality {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 60px 20px;
      max-width: 1100px;
      margin: 0 auto;
      flex-wrap: wrap;
      gap: 30px;
    }

    .quality .img-box {
      background-color: #e5e4e2;
      width: 45%;
      height: 260px;
      border-radius: 10px;
    }

    .quality .text {
      flex: 1;
      min-width: 250px;
    }

    .quality h4 {
      font-size: 20px;
      color: #5e3d1d;
      margin-bottom: 10px;
    }

    .quality h2 {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 15px;
      color: #3a2d1d;
    }

    .quality p {
      color: #7a6b5e;
      margin-bottom: 25px;
      max-width: 400px;
    }

    .icons {
      display: flex;
      gap: 40px;
    }

    .icons div {
      text-align: center;
    }

    .icons span {
      font-size: 30px;
      display: block;
      margin-bottom: 5px;
    }

    /* FOOTER */
    footer {
      background-color: #f8f7f6;
      text-align: center;
      padding: 25px 10px;
      color: #7a6b5e;
      font-size: 14px;
      border-top: 1px solid #e5e4e2;
    }

    footer a {
      color: #5e3d1d;
      text-decoration: none;
      font-weight: 500;
    }

    @media (max-width: 768px) {
      .image-grid {
        grid-template-columns: 1fr;
      }

      .quality {
        flex-direction: column;
      }

      .quality .img-box {
        width: 100%;
      }
    }

    
  </style>
</head>
<body>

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
      <a href="#" class="icon-link position-relative">
        <i class="bi bi-cart3 fs-5"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark text-white" style="font-size:10px;">2</span>
      </a>
      <a href="#" class="icon-link"><i class="bi bi-person fs-5"></i></a>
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


  <!-- PAGE HEADER -->
  <section class="page-header">
    <h2>About Us</h2>
    <p>Home / About Us</p>
  </section>

  <!-- ABOUT SECTION -->
  <section class="about">
    <h3>Crafted with Care: Fine Materials, Thoughtful Design</h3>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aliquam pariatur, accusamus repudiandae autem odit modi delectus animi iste voluptatem.</p>
    <img src="logo.png" alt="Fatimah Collection Logo" class="logo">

    <div class="image-grid">
      <div></div>
      <div></div>
      <div></div>
    </div>
  </section>

  <!-- PRODUCT QUALITY SECTION -->
  <section class="quality">
    <div class="img-box"></div>
    <div class="text">
      <h4>Our Product Quality</h4>
      <h2>We Make Things Comfy, Pretty, and Fancy</h2>
      <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Necessitatibus saepe quos quisquam.</p>
      <div class="icons">
        <div>
          <span>🧵</span>
          <p>100% Cotton</p>
        </div>
        <div>
          <span>🌬️</span>
          <p>Breathable Fabric</p>
        </div>
      </div>
    </div>
  </section>


</body>
</html>

<?php include '../components/footer.php'; ?>
