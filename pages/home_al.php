<?php
// index.php - Landing page Fatimah Collection (pure CSS, no framework)
// NOTE: letakkan gambar di folder: assets/img/
// - Main Hero Photo: assets/img/Main Hero Photo.png
// - produk/testimoni/blog/ig: sesuai nama file yang kamu punya

// Dummy produk (ganti dengan query DB nanti)
$produk = [
  ["nama" => "Hijab Premium", "harga" => 120000, "gambar" => "assets/img/produk1.jpg"],
  ["nama" => "Khimar Daily", "harga" => 95000, "gambar" => "assets/img/produk2.jpg"],
  ["nama" => "Pashmina Voal", "harga" => 85000, "gambar" => "assets/img/produk3.jpg"],
  ["nama" => "Syar’i Set", "harga" => 180000, "gambar" => "assets/img/produk4.jpg"]
];

// Dummy blog/news
$blogs = [
  ["judul"=>"Tips Memilih Hijab Sesuai Bentuk Wajah","img"=>"assets/img/blog1.jpg","excerpt"=>"Temukan gaya hijab terbaik untuk kamu."],
  ["judul"=>"Trend Warna Muslimah 2025","img"=>"assets/img/blog2.jpg","excerpt"=>"Lihat koleksi warna terbaru tahun ini."],
  ["judul"=>"Perawatan Hijab Agar Tetap Awet","img"=>"assets/img/blog3.jpg","excerpt"=>"Cara mencuci dan merawat hijab favoritmu."]
];

// Dummy testimoni
$testi = [
  ["nama"=>"Aisyah, Bandung", "pesan"=>"Produk berkualitas dan pengiriman cepat!","img"=>"assets/img/testi1.jpg"],
  ["nama"=>"Fatimah, Surabaya", "pesan"=>"Desainnya elegan dan nyaman dipakai.","img"=>"assets/img/testi2.jpg"]
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Fatimah Collection — Landing</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    /* ========== Variables ========== */
    :root{
      --pink: #f8dce2;
      --accent: #5E3D1D; /* coklat */
      --accent-dark: #7b5234;
      --muted: #666666;
      --bg: #fffdfb;
      --card: #ffffff;
      --radius: 14px;
    }
    /* ========== Reset & base ========== */
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family:'Poppins',sans-serif;
      background:var(--bg);
      color:#2b2320;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      line-height:1.45;
    }
    a{color:inherit;text-decoration:none}
    img{max-width:100%;display:block}

    .container{width:1180px;max-width:calc(100% - 40px);margin:0 auto}

    /* ========== Top promo bar ========== */
    .promo{
      background:var(--pink);
      text-align:center;
      padding:8px 0;
      font-size:14px;
      color:#3b2b26;
    }
    .promo a{font-weight:600;text-decoration:underline;color:#3b2b26}

    /* ========== Header/Nav ========== */
    header{
      background:#fff;
      position:sticky;
      top:0;
      z-index:40;
      box-shadow:0 1px 8px rgba(15,10,8,0.04);
    }
    .nav-wrap{display:flex;align-items:center;justify-content:space-between;padding:18px 0}
    .brand{
      font-family:'Playfair Display',serif;
      color:var(--accent);
      font-size:22px;
      line-height:1;
      letter-spacing:2px;
      font-weight:700;
    }
    .brand small{display:block;font-size:11px;letter-spacing:3px;margin-top:4px;opacity:0.8}
    nav ul{display:flex;gap:18px;align-items:center;list-style:none;padding:0;margin:0}
    nav a.navlink{font-weight:600;color:#47362f;font-size:15px;padding:6px 10px;border-radius:8px}
    nav a.navlink:hover{background:rgba(94,61,29,0.06)}
    .icons{display:flex;gap:12px;align-items:center}
    .icon-btn{width:40px;height:40px;border-radius:8px;display:inline-grid;place-items:center;background:transparent;border:1px solid transparent;cursor:pointer}
    .icon-badge{position:relative}
    .icon-badge .badge{
      position:absolute;right:-6px;top:-6px;background:#2b2320;color:#fff;padding:4px 6px;border-radius:999px;font-size:11px
    }

    /* ========== Hero ========== */
    .hero{
      position:relative;
      overflow:visible;
      padding:40px 0 60px;
      background:linear-gradient(180deg,#fffaf8 0%, #fff7f6 40%);
    }
    .hero-inner{display:flex;align-items:center;gap:30px;min-height:520px}
    .hero-left{width:55%;padding:20px 0}
    .hero-left h1{
      font-family:'Playfair Display',serif;
      font-size:46px;
      color:var(--accent);
      margin:0 0 18px;
      line-height:1.05;
    }
    .hero-left p{color:var(--muted);font-size:16px;margin:0 0 22px;max-width:560px}
    .cta-row{display:flex;gap:12px;align-items:center}
    .btn-primary{
      background:var(--accent);
      color:#fff;padding:12px 26px;border-radius:28px;border:none;font-weight:600;cursor:pointer;box-shadow:0 6px 18px rgba(124,82,52,0.12);
      transition:transform .18s ease,background .18s ease;
    }
    .btn-primary:hover{transform:translateY(-3px);background:var(--accent-dark)}
    .btn-ghost{background:transparent;padding:10px 18px;border-radius:999px;border:1px solid rgba(43,35,32,0.08);font-weight:600}

    /* Right hero photo - pixel-perfect sized box */
    .hero-right{width:45%;display:flex;justify-content:flex-end;position:relative;padding-right:20px}
    .hero-photo{
      width:524px;height:647px;border-radius:18px;overflow:hidden;box-shadow:0 30px 60px rgba(30,20,15,0.08);
      flex-shrink:0;
      background:#eee center/cover no-repeat;
    }

    /* small stats row below hero */
    .hero-stats{display:flex;gap:18px;margin-top:22px;align-items:center}
    .stat{background:var(--card);padding:12px 16px;border-radius:12px;box-shadow:0 8px 18px rgba(15,10,8,0.03);display:flex;gap:10px;align-items:center}
    .stat .num{font-weight:700;color:var(--accent)}
    .stat small{color:var(--muted);display:block;font-size:13px}

    /* ========== Categories Grid ========== */
    .categories{padding:40px 0}
    .cat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
    .cat-card{background:var(--card);border-radius:14px;overflow:hidden;padding:18px;text-align:center;box-shadow:0 8px 24px rgba(15,10,8,0.03)}
    .cat-card img{height:170px;object-fit:cover;border-radius:10px;margin-bottom:10px}

    /* ========== Best Seller ========== */
    .section-title{font-family:'Playfair Display',serif;color:var(--accent);font-size:26px;margin:6px 0 20px}
    .prod-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    .prod{background:var(--card);border-radius:14px;overflow:hidden;box-shadow:0 8px 24px rgba(15,10,8,0.04);display:flex;flex-direction:column}
    .prod .thumb{height:300px;background:#f6f4f3 center/cover no-repeat}
    .prod .body{padding:14px 16px;flex:1;display:flex;flex-direction:column;justify-content:space-between}
    .prod h5{margin:0 0 8px;font-size:16px;color:var(--accent)}
    .price{color:var(--muted);font-weight:600}
    .prod .actions{display:flex;gap:10px;align-items:center;margin-top:12px}
    .outline-btn{border-radius:10px;padding:8px 12px;border:1px solid rgba(43,35,32,0.08);background:transparent;cursor:pointer}

    /* small label */
    .label{display:inline-block;background:var(--pink);padding:6px 10px;border-radius:999px;font-size:13px;color:var(--accent);font-weight:600}

    /* ========== Promo banner (wide) ========== */
    .promo-banner{margin:36px 0;padding:26px;border-radius:14px;background:linear-gradient(90deg,#fff 0%, #fff7f6 100%);display:flex;align-items:center;gap:18px;box-shadow:0 10px 30px rgba(15,10,8,0.03)}
    .promo-banner .left{flex:1}
    .promo-banner .right{width:260px}

    /* ========== Deals of the Day ========== */
    .deals{display:grid;grid-template-columns:2fr 1fr;gap:18px;margin:30px 0}
    .deal-card{background:var(--card);padding:18px;border-radius:14px;box-shadow:0 10px 30px rgba(15,10,8,0.03)}

    /* ========== Instagram row ========== */
    .ig-row{display:flex;gap:12px;margin:18px 0}
    .ig-row .ig{flex:1;border-radius:12px;overflow:hidden;height:110px;background:#f4f2f2 center/cover no-repeat}

    /* ========== Testimonial ========== */
    .testi-wrap{display:flex;gap:18px;align-items:flex-start}
    .testi-list{display:flex;flex-direction:column;gap:12px;width:360px}
    .testi-card{background:var(--card);padding:16px;border-radius:12px;box-shadow:0 8px 18px rgba(15,10,8,0.03)}

    /* ========== Blog cards ========== */
    .blog-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:12px}

    /* ========== Subscribe ========== */
    .subscribe{background:var(--pink);padding:32px;border-radius:14px;margin:30px 0;display:flex;align-items:center;justify-content:space-between}
    .subscribe .form{display:flex;gap:12px;align-items:center}
    .input-pill{padding:12px 16px;border-radius:40px;border:1px solid rgba(43,35,32,0.08);min-width:320px}

    /* ========== Footer (from user) ========== */
    footer{background:var(--pink);padding:34px 0;color:#5b463d;margin-top:40px}
    footer .col{margin-bottom:10px}
    footer hr{border:none;border-top:1px solid rgba(43,35,32,0.12);margin:22px 0}

    /* ========== Utilities & Effects ========== */
    .center{text-align:center}
    .muted{color:var(--muted)}
    .small{font-size:13px}
    .round{border-radius:999px}
    .shadow-soft{box-shadow:0 12px 30px rgba(15,10,8,0.06)}

    /* Fade-in on scroll - initial */
    .reveal{opacity:0;transform:translateY(18px);transition:all .7s cubic-bezier(.2,.9,.25,1)}
    .reveal.show{opacity:1;transform:none}

    /* Responsive */
    @media (max-width:1100px){
      .hero-inner{flex-direction:column-reverse;align-items:center}
      .hero-left{width:100%;text-align:center}
      .hero-right{width:100%;display:flex;justify-content:center}
      .hero-photo{width:380px;height:470px}
      .prod-grid{grid-template-columns:repeat(2,1fr)}
      .cat-grid{grid-template-columns:repeat(2,1fr)}
      .container{max-width:calc(100% - 30px)}
    }
    @media (max-width:640px){
      nav ul{display:none}
      .container{padding:0 18px}
      .prod-grid{grid-template-columns:1fr}
      .hero-photo{width:300px;height:380px}
      .promo-banner{flex-direction:column;align-items:flex-start}
      .subscribe{flex-direction:column;gap:12px;align-items:flex-start}
    }
  </style>
</head>
<body>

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
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="home_al.php">Home</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="shop.php">Shop</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="#">Women</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="#">Men</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="#">Accessories</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="aboutus.php">About Us</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="#">Contact Us</a></li>
        <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="#">Blog</a></li>
      </ul>
    </div>

    <!-- Icons -->
    <div class="d-flex align-items-center gap-3">
      <a href="#" class="icon-link"><i class="bi bi-search fs-5"></i></a>
      <a href="wishlist.php" class="icon-link"><i class="bi bi-heart fs-5"></i></a>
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

  <!-- ===== HERO ===== -->
  <main id="home">
    <section class="hero">
      <div class="container hero-inner">
        <div class="hero-left reveal">
          <div class="label">New Arrivals</div>
          <h1>Elegance in Modesty<br><span style="font-size:20px;color:var(--muted);font-weight:500">Your Muslimah Fashion Destination</span></h1>
          <p>Discover curated hijabs, abayas, and modest dresses designed with comfort and modern elegance in mind.</p>
          <div class="cta-row">
            <button class="btn-primary">Shop Now</button>
            <button class="btn-ghost">Explore Collection</button>
          </div>

          <div class="hero-stats" style="margin-top:28px">
            <div class="stat">
              <div>
                <div class="num">+10K</div>
                <small>Happy Customers</small>
              </div>
            </div>
            <div class="stat">
              <div>
                <div class="num">100+</div>
                <small>Designs</small>
              </div>
            </div>
            <div class="stat">
              <div>
                <div class="num">Fast</div>
                <small>Shipping</small>
              </div>
            </div>
          </div>
        </div>

        <div class="hero-right reveal">
          <div class="hero-photo" style="background-image:url('assets/img/Main Hero Photo.png');"></div>
        </div>
      </div>
    </section>

    <!-- ===== Categories ===== -->
    <section id="category" class="categories container reveal" style="padding-top:10px;padding-bottom:20px">
      <h3 class="section-title">Shop by Category</h3>
      <div class="cat-grid">
        <div class="cat-card">
          <img src="assets/img/category1.jpg" alt="cat1">
          <h4>Kerudung</h4>
        </div>
        <div class="cat-card">
          <img src="assets/img/category2.jpg" alt="cat2">
          <h4>Kerudung Instan</h4>
        </div>
        <div class="cat-card">
          <img src="assets/img/category3.jpg" alt="cat3">
          <h4>Pashmina</h4>
        </div>
        <div class="cat-card">
          <img src="assets/img/category4.jpg" alt="cat4">
          <h4>Abaya</h4>
        </div>
      </div>
    </section>

    <!-- ===== Best Seller/Hero grid like image blocks ===== -->
    <section id="bestseller" class="container reveal" style="padding-top:28px">
      <div style="display:flex;justify-content:space-between;align-items:center">
        <h3 class="section-title">Our Top Seller Hijabs</h3>
        <div class="small muted">See all →</div>
      </div>

      <div style="display:flex;gap:18px;margin-top:18px;align-items:flex-start">
        <div style="flex:1">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
            <div class="prod">
              <div class="thumb" style="background-image:url('assets/img/best1.jpg')"></div>
              <div class="body">
                <div>
                  <h5>Yukens</h5>
                  <div class="price">Rp 150.000</div>
                </div>
                <div class="actions">
                  <button class="outline-btn">View</button>
                  <button class="outline-btn">Add</button>
                </div>
              </div>
            </div>

            <div class="prod">
              <div class="thumb" style="background-image:url('assets/img/best2.jpg')"></div>
              <div class="body">
                <div>
                  <h5>Kerudung</h5>
                  <div class="price">Rp 120.000</div>
                </div>
                <div class="actions">
                  <button class="outline-btn">View</button>
                  <button class="outline-btn">Add</button>
                </div>
              </div>
            </div>

            <div class="prod" style="grid-column:span 2">
              <div class="thumb" style="background-image:url('assets/img/best3.jpg');height:260px"></div>
              <div class="body">
                <div>
                  <h5>Cocoa</h5>
                  <div class="price">Rp 180.000</div>
                </div>
                <div class="actions">
                  <button class="outline-btn">View</button>
                  <button class="outline-btn">Add</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <aside style="width:320px">
          <div class="card shadow-soft" style="padding:18px;border-radius:12px;">
            <h4 style="margin:0 0 10px">New Season</h4>
            <p class="muted small">Explore curated looks for everyday elegance.</p>
            <img src="assets/img/side-model.jpg" alt="side" style="width:100%;border-radius:10px;margin-top:10px">
          </div>
        </aside>
      </div>
    </section>

    <!-- ===== Our Top Seller Products (grid) ===== -->
    <section class="container reveal" style="padding-top:34px">
      <h3 class="section-title">Our Top Seller Products</h3>
      <div class="prod-grid" style="margin-top:18px">
        <?php foreach($produk as $p): ?>
          <div class="prod">
            <div class="thumb" style="background-image:url('<?=htmlspecialchars($p['gambar'])?>');"></div>
            <div class="body">
              <div>
                <h5><?=htmlspecialchars($p['nama'])?></h5>
                <div class="price">Rp <?=number_format($p['harga'],0,',','.')?></div>
              </div>
              <div class="actions">
                <button class="outline-btn">Details</button>
                <button class="outline-btn">Add to Cart</button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- ===== Promo Banner ===== -->
    <section class="container reveal" style="padding-top:34px">
      <div class="promo-banner">
        <div class="left">
          <h3 style="margin:0 0 6px">25% Off All Syar'i Fashion</h3>
          <p class="muted small" style="margin:0">Limited Time Offer — Explore the selected collection now.</p>
        </div>
        <div class="right">
          <button class="btn-primary" style="width:100%">Shop Promo</button>
        </div>
      </div>
    </section>

    <!-- ===== Deals of the Day ===== -->
    <section id="deals" class="container reveal" style="padding-top:18px">
      <h3 class="section-title">Deals of the Day</h3>
      <div class="deals" style="margin-top:12px">
        <div class="deal-card">
          <h4>Ramadhan Special</h4>
          <p class="muted">Diskon hingga 40% untuk semua produk terpilih. Jangan sampai ketinggalan!</p>
          <img src="assets/img/deal-main.jpg" alt="deal" style="width:100%;border-radius:12px;margin-top:12px">
        </div>
        <div class="deal-card">
          <h5>Last Chance</h5>
          <p class="muted small">Hanya tersisa beberapa stok.</p>
          <div style="margin-top:12px">
            <div style="background:#fff;padding:12px;border-radius:10px">Product A - 40% OFF</div>
            <div style="background:#fff;padding:12px;border-radius:10px;margin-top:8px">Product B - 30% OFF</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== Instagram follow strip ===== -->
    <section class="container reveal" style="padding-top:30px">
      <h3 class="section-title">Follow Us on Instagram</h3>
      <p class="muted small">@fatimah.collection</p>
      <div class="ig-row" style="margin-top:12px">
        <div class="ig" style="background-image:url('assets/img/ig1.jpg')"></div>
        <div class="ig" style="background-image:url('assets/img/ig2.jpg')"></div>
        <div class="ig" style="background-image:url('assets/img/ig3.jpg')"></div>
        <div class="ig" style="background-image:url('assets/img/ig4.jpg')"></div>
      </div>
    </section>

    <!-- ===== Testimonial & Quote ===== -->
    <section class="container reveal" style="padding-top:34px;display:flex;gap:18px;align-items:flex-start">
      <div class="testi-wrap" style="flex:1">
        <div class="testi-list">
          <?php foreach($testi as $t): ?>
            <div class="testi-card">
              <div style="display:flex;gap:12px;align-items:center">
                <img src="<?=htmlspecialchars($t['img'])?>" width="64" height="64" style="border-radius:999px;object-fit:cover">
                <div>
                  <div style="font-weight:700"><?=htmlspecialchars($t['nama'])?></div>
                  <div class="small muted">Verified Buyer</div>
                </div>
              </div>
              <p style="margin:10px 0 0;font-style:italic;color:var(--muted)"><?=htmlspecialchars($t['pesan'])?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div style="width:520px">
        <div class="card shadow-soft" style="padding:18px;border-radius:12px;">
          <h4>Customer Review</h4>
          <p class="muted small">“Puas dengan kualitas bahan dan pelayanan”</p>
          <div style="display:flex;gap:8px;margin-top:8px"><div style="background:var(--accent);width:18px;height:18px;border-radius:4px"></div><div style="background:#e9d6d6;height:18px;border-radius:4px;flex:1"></div></div>
        </div>
      </div>
    </section>

    <!-- ===== Blog / News ===== -->
    <section id="blog" class="container reveal" style="padding-top:34px">
      <h3 class="section-title">Our Latest News & Blogs</h3>
      <div class="blog-grid">
        <?php foreach($blogs as $b): ?>
          <div class="card border" style="border-radius:12px;overflow:hidden">
            <img src="<?=$b['img']?>" alt="<?=$b['judul']?>">
            <div style="padding:14px">
              <h5 style="margin:0 0 8px"><?=$b['judul']?></h5>
              <p class="muted small" style="margin:0 0 10px"><?=$b['excerpt']?></p>
              <a href="#" class="small" style="color:var(--accent)">Read More →</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- ===== Subscribe / Newsletter ===== -->
    <section class="container reveal" style="padding-top:34px">
      <div class="subscribe">
        <div>
          <h3 style="margin:0 0 6px">Subscribe to Our Newsletter</h3>
          <p class="small muted" style="margin:0">Get updates on our latest collection and exclusive offers!</p>
        </div>

        <form class="form" onsubmit="event.preventDefault(); alert('Terima kasih! Email Anda telah terdaftar.');">
          <input class="input-pill" type="email" placeholder="Masukkan email Anda" required>
          <button class="btn-primary" type="submit">Subscribe</button>
        </form>
      </div>
    </section>

  </main>

  <!-- ========== Scripts (pure JS) ========== -->
  <script>
    // Simple reveal on scroll
    function revealOnScroll() {
      const reveals = document.querySelectorAll('.reveal');
      const viewportHeight = window.innerHeight;
      for (let el of reveals) {
        const rect = el.getBoundingClientRect();
        if (rect.top <= viewportHeight - 80) el.classList.add('show');
      }
    }
    window.addEventListener('load', revealOnScroll);
    window.addEventListener('scroll', revealOnScroll);

    // Smooth scroll for nav links
    document.querySelectorAll('a[href^="#"]').forEach(a=>{
      a.addEventListener('click', function(e){
        e.preventDefault();
        const id = this.getAttribute('href').slice(1);
        const el = document.getElementById(id);
        if (el) el.scrollIntoView({behavior:'smooth',block:'start'});
      });
    });

    // Minimal carousel for IG row (auto scroll effect)
    (function(){
      const igs = document.querySelectorAll('.ig');
      if (!igs.length) return;
      let idx = 0;
      setInterval(()=> {
        idx = (idx+1) % igs.length;
        igs.forEach((g,i)=> g.style.transform = `translateY(${(i-idx)*120}px)`);
      }, 3000);
    })();

    // Optional: placeholder add-to-cart interaction
    document.querySelectorAll('.outline-btn').forEach(btn=>{
      btn.addEventListener('click', ()=>{
        btn.textContent = 'Added';
        btn.style.opacity = '0.85';
        setTimeout(()=>{ btn.textContent = 'Add to Cart'; btn.style.opacity = '1'; }, 900);
      });
    });
  </script>
</body>
</html>


<?php include '../components/footer.php'; ?>
