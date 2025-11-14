<?php include '../config/koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Fatimah Collection</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    /* ====== Global ====== */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #F7F7F7;
      color: #333;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* ====== Section ====== */
    .contact-section {
      width: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 60px 20px;
      background-color: #fff;
    }
    .contact-container {
      width: 100%;
      max-width: 1100px;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
      gap: 40px;
      overflow: hidden;
    }

    /* ====== Left Form ====== */
    .contact-form {
      padding: 50px 40px;
    }
    .contact-title {
      text-align: center;
      margin-bottom: 25px;
    }
    .contact-title h1 {
      color: #5e3d1d;
      font-size: 2rem;
      margin-bottom: 10px;
    }
    .contact-title p {
      color: #777;
      font-size: 14px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    input, textarea {
      width: 100%;
      padding: 12px 14px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 15px;
      background: #fdfdfd;
      transition: border-color 0.3s, box-shadow 0.3s;
    }
    input:focus, textarea:focus {
      border-color: #5e3d1d;
      box-shadow: 0 0 6px rgba(94, 61, 29, 0.3);
      outline: none;
    }
    textarea {
      resize: none;
      height: 120px;
    }
    button {
      background: #5e3d1d;
      color: white;
      border: none;
      padding: 14px;
      border-radius: 8px;
      font-weight: 500;
      cursor: pointer;
      font-size: 16px;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
    }
    button:hover {
      background: #7a532b;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(94, 61, 29, 0.25);
    }

    /* ====== Right Image + Social ====== */
    .contact-image {
  position: relative;
  background: url('../assets/img/kontak-img.jpeg') center/cover no-repeat;
  display: flex;
  align-items: flex-end;
  justify-content: center;
  height: 100vh; /* pastikan punya tinggi */
  transition: all 0.5s ease; /* animasi halus saat hover */
  filter: brightness(90%);
}

/* Efek hover */
.contact-image:hover {
  transform: scale(1.05); /* efek zoom sedikit */
  filter: brightness(110%); /* gambar jadi sedikit lebih cerah */
}

    .social-icons {
      position: absolute;
      bottom: 30px;
      display: flex;
      gap: 20px;
    }
    .social-icons a {
      width: 40px;
      height: 40px;
      background: white;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
    }
    .social-icons a:hover {
      transform: translateY(-4px) scale(1.1);
      box-shadow: 0 6px 14px rgba(94,61,29,0.25);
    }
    .social-icons img {
      width: 22px;
      height: 22px;
    }

    /* ====== Alert (Popup) ====== */
    .alert-popup {
      position: fixed;
      top: 30px;
      right: 30px;
      background: #d4edda;
      color: #155724;
      padding: 14px 18px;
      border-radius: 8px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      opacity: 0;
      transform: translateY(-20px);
      animation: fadeIn 0.6s forwards;
      z-index: 999;
    }
    @keyframes fadeIn {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media (max-width: 768px) {
      .contact-container {
        grid-template-columns: 1fr;
      }
      .contact-image {
        height: 300px;
      }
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


<section class="contact-section">
  <div class="contact-container">
    <!-- Left Side: Form -->
    <div class="contact-form">
      <div class="contact-title">
        <h1>Contact Us</h1>
        <p>Hubungi kami untuk pertanyaan, kerjasama, atau saran.</p>
      </div>

      <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
          $name = mysqli_real_escape_string($conn, $_POST['name']);
          $email = mysqli_real_escape_string($conn, $_POST['email']);
          $subject = mysqli_real_escape_string($conn, $_POST['subject']);
          $message = mysqli_real_escape_string($conn, $_POST['message']);

          $query = "INSERT INTO contact_messages (name, email, subject, message)
                    VALUES ('$name', '$email', '$subject', '$message')";

          if (mysqli_query($conn, $query)) {
              echo "<div class='alert-popup'>✅ Pesan Anda berhasil dikirim!</div>";
          } else {
              echo "<div class='alert-popup' style='background:#f8d7da;color:#721c24;'>❌ Gagal mengirim pesan.</div>";
          }
      }
      ?>

      <form method="POST">
        <input type="text" name="name" placeholder="Nama Anda" required>
        <input type="email" name="email" placeholder="Email Anda" required>
        <input type="text" name="subject" placeholder="Subjek Pesan">
        <textarea name="message" placeholder="Tulis pesan Anda..." required></textarea>
        <button type="submit">Kirim Pesan</button>
      </form>
    </div>

    <!-- Right Side: Image & Icons -->
    <div class="contact-image">
      <div class="social-icons">
        <a href="https://www.youtube.com/@FatimahCollection" target="_blank">
          <img src="https://cdn-icons-png.flaticon.com/512/1384/1384060.png" alt="YouTube">
        </a>
        <a href="https://www.tiktok.com/@FatimahCollection" target="_blank">
          <img src="https://cdn-icons-png.flaticon.com/512/3046/3046120.png" alt="TikTok">
        </a>
        <a href="https://www.instagram.com/fatimahcollection" target="_blank">
          <img src="https://cdn-icons-png.flaticon.com/512/1384/1384063.png" alt="Instagram">
        </a>
        <a href="https://twitter.com/FatimahStore" target="_blank">
          <img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="Twitter">
        </a>
        <a href="https://wa.me/6281234567890" target="_blank">
          <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp">
        </a>
      </div>
    </div>
  </div>
</section>

<script>
  // Hapus popup otomatis setelah 3 detik
  setTimeout(() => {
    const popup = document.querySelector('.alert-popup');
    if (popup) popup.style.display = 'none';
  }, 3000);
</script>

</body>
</html>
<?php include '../components/footer.php'; ?>