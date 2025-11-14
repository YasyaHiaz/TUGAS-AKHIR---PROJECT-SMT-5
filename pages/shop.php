<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Fatimah Collection — Shop</title>

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
  .card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  overflow: hidden;
  transition: transform 0.2s;
  display: flex;
  flex-direction: column;
}
.card:hover {
  transform: translateY(-3px);
}

.thumb {
  width: 100%;
  height: 220px;
  background-size: cover;
  background-position: center;
}

.card-body {
  padding: 16px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.product-title {
  font-weight: 600;
  font-size: 16px;
  color: #5E3D1D;
  margin-bottom: 4px;
}

.product-meta {
  font-size: 13px;
  color: #5E3D1D99;
  margin-bottom: 12px;
}

.product-footer {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.price {
  font-size: 15px;
  font-weight: 600;
  color: #5E3D1D;
}

.actions {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.btn-view, .btn-add {
  flex: 1;
  padding: 8px 12px;
  border: none;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  transition: 0.2s;
}

.btn-view {
  display: inline-block;
  text-align: center;
  text-decoration: none;
  background-color: #E5E4E2;
  color: #5E3D1D;
  border-radius: 8px;
  padding: 8px 12px;
  font-size: 13px;
  font-weight: 500;
  transition: 0.2s;
}
.btn-view:hover {
  background-color: #FAD3D8;
  color: #5E3D1D;
}

.btn-add {
  background-color: #5E3D1D;
  color: #fff;
}
.btn-add:hover {
  background-color: #FAD3D8;
  color: #5E3D1D;
}

  /* === Theme (sama seperti Home) === */
  :root{
    --pink: #fad3d8;        /* Pale Pink */
    --accent: #5E3D1D;      /* Liver - coklat */
    --accent-dark: #7b5234;
    --muted: #6b5b55;
    --bg: #fffdfb;
    --card: #ffffff;
    --frame-max: 1180px;
    --radius: 14px;
  }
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

  /* Container / frame sama seperti home */
  .container{width:100%;max-width:var(--frame-max);margin:0 auto;padding:0 20px}

  /* Header (copas dari home) */
  header{
    background:#fff;
    position:sticky;
    top:0;
    z-index:60;
    box-shadow:0 1px 8px rgba(15,10,8,0.04);
  }
  .nav-wrap{display:flex;align-items:center;justify-content:space-between;padding:14px 0}
  .brand{
    font-family:'Playfair Display',serif;
    color:var(--accent);
    font-size:22px;
    line-height:1;
    letter-spacing:2px;
    font-weight:700;
  }
  nav ul{display:flex;gap:18px;align-items:center;list-style:none;padding:0;margin:0}
  nav a.navlink{font-weight:600;color:#47362f;font-size:15px;padding:6px 10px;border-radius:8px}
  nav a.navlink:hover{background:rgba(94,61,29,0.06)}

  /* Page layout: sidebar + main */
  .layout { display:flex; gap:22px; align-items:flex-start; margin-top:22px; padding-bottom:60px; }
  aside.sidebar{
    width:280px;
    background:var(--card);
    border-radius:12px;
    padding:18px;
    box-shadow:0 8px 24px rgba(15,10,8,0.03);
    position:sticky; top:70px; height:fit-content;
  }
  main.main { flex:1; }

  /* Filters (styled like home cards) */
  .filter-title{font-family:'Playfair Display',serif;color:var(--accent);font-size:16px;margin-bottom:10px}
  .filter-group{margin-bottom:16px}
  .checkbox-list, .radio-list{display:flex;flex-direction:column;gap:8px;max-height:220px;overflow:auto;padding-right:6px}
  label.inline{display:flex;align-items:center;gap:8px;font-size:14px;color:#2a1f1c}
  input[type="checkbox"], input[type="radio"]{width:16px;height:16px}

  .price-row{display:flex;gap:10px;align-items:center}
  .apply-btn{background:var(--accent);color:#fff;border:none;padding:10px 14px;border-radius:10px;cursor:pointer;font-weight:600}
  .clear-btn{background:#fff;border:1px solid rgba(43,35,32,0.08);padding:10px 12px;border-radius:10px;cursor:pointer}

  /* Top controls in main */
  .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:12px}
  .top-left{color:var(--muted);font-size:13px}
  .controls{display:flex;gap:10px;align-items:center}
  select{padding:8px;border-radius:8px;border:1px solid rgba(43,35,32,0.08);font-size:14px}

  /* Product grid (matching home product cards) */
  .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
  .card{background:var(--card);border-radius:12px;overflow:hidden;box-shadow:0 8px 24px rgba(15,10,8,0.03);display:flex;flex-direction:column}
  .card .thumb{height:320px;background-size:cover;background-position:center}
  .card-body{padding:12px;display:flex;flex-direction:column;gap:10px;flex:1}
  .product-title{font-size:15px;color:var(--accent);font-weight:700}
  .product-meta{font-size:14px;color:var(--muted);display:flex;justify-content:space-between;align-items:center}
  .price{font-weight:700;color:#2b2320}

  /* Actions */
  .actions{display:flex;gap:8px}
  .btn-outline{border:1px solid rgba(43,35,32,0.08);background:transparent;padding:8px 12px;border-radius:10px;cursor:pointer}

  /* Pagination */
  .pagination{display:flex;gap:8px;justify-content:center;margin-top:18px}
  .page-btn{padding:8px 12px;border-radius:8px;border:1px solid rgba(43,35,32,0.08);background:#fff;cursor:pointer}
  .page-btn.active{background:var(--accent);color:#fff;border-color:var(--accent)}

  /* Responsive same as home */
  @media (max-width:1100px){
    .layout{flex-direction:column}
    aside.sidebar{position:static;width:100%}
    .grid{grid-template-columns:repeat(2,1fr)}
  }
  @media (max-width:640px){
    nav ul{display:none}
    .grid{grid-template-columns:1fr}
    .card .thumb{height:260px}
  }

  /* small helper text */
  .muted{color:var(--muted);font-size:13px}
  .label{display:inline-block;background:var(--pink);padding:6px 10px;border-radius:999px;font-size:13px;color:var(--accent);font-weight:600}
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
<div class="container" style="padding-top:22px; padding-bottom:60px;">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:18px;">
    <div>
      <div class="label">Shop</div>
      <h2 style="margin:8px 0 0;font-family:'Playfair Display',serif;color:var(--accent);">Koleksi Kami</h2>
      <div class="muted" style="margin-top:6px">Temukan pilihan hijab, gamis, setelan, dan aksesori</div>
    </div>
    <div style="display:flex;gap:12px;align-items:center">
      <button class="btn-outline" id="openFiltersMobile" style="display:none">Filter</button>
      <div class="muted">Menampilkan <span id="totalCount">0</span> produk</div>
    </div>
  </div>

  <div class="layout">
    <!-- SIDEBAR FILTER -->
    <aside class="sidebar" id="sidebarFilters">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
        <div style="font-weight:700">Filter</div>
        <div style="display:flex;gap:8px">
          <button class="clear-btn" id="resetBtn">Reset</button>
          <button class="apply-btn" id="applyBtn">Terapkan</button>
        </div>
      </div>

      <div class="filter-group">
        <div class="filter-title">Kategori</div>
        <div class="checkbox-list" id="categoryList"></div>
      </div>

      <div class="filter-group">
        <div class="filter-title">Harga (maks)</div>
        <div class="muted" style="font-size:13px">Rp <span id="priceLabel">0</span></div>
        <div class="price-row" style="margin-top:8px">
          <input id="priceRange" type="range" min="0" max="1000000" step="5000" value="1000000" />
        </div>
      </div>

      <div class="filter-group">
        <div class="filter-title">Warna</div>
        <div class="checkbox-list" id="colorList"></div>
      </div>

      <div class="filter-group">
        <div class="filter-title">Ukuran</div>
        <div class="checkbox-list" id="sizeList"></div>
      </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">
      <div class="topbar">
        <div class="top-left muted" id="resultText">Menampilkan semua produk</div>
        <div class="controls">
          <label class="muted">Sort:</label>
          <select id="sortSelect">
            <option value="default">Default</option>
            <option value="price-asc">Harga: Rendah → Tinggi</option>
            <option value="price-desc">Harga: Tinggi → Rendah</option>
            <option value="newest">Terbaru</option>
          </select>

          <label class="muted">Per Halaman:</label>
          <select id="perPageSelect">
            <option value="6">6</option>
            <option value="9" selected>9</option>
            <option value="12">12</option>
          </select>
        </div>
      </div>

      <div class="grid" id="productGrid"></div>

      <div class="pagination" id="pagination"></div>
    </main>
  </div>
</div>

<?php include '../components/footer.php'; ?>

<script>
/* =========================
   Data produk (dummy)
   ========================= */
const products = [
  {id:1,name:"Pashmina Motif A",category:"Hijab",color:["Blue"],sizes:["M","L"],price:220000,img:"https://via.placeholder.com/800x1000?text=Hijab+1",created:202505},
  {id:2,name:"Hijab Segi Empat B",category:"Hijab",color:["Green"],sizes:["S","M"],price:150000,img:"https://via.placeholder.com/800x1000?text=Hijab+2",created:202504},
  {id:3,name:"Gamis Modern C",category:"Gamis",color:["Blue"],sizes:["L","XL"],price:320000,img:"https://via.placeholder.com/800x1000?text=Gamis+1",created:202501},
  {id:4,name:"Dress Long D",category:"Dress",color:["Pink"],sizes:["S","M"],price:275000,img:"https://via.placeholder.com/800x1000?text=Dress+1",created:202403},
  {id:5,name:"Setelan Koko E",category:"Koko",color:["White"],sizes:["M","L"],price:200000,img:"https://via.placeholder.com/800x1000?text=Koko+1",created:202502},
  {id:6,name:"Hijab Printed F",category:"Hijab",color:["Blue","Pink"],sizes:["S","M"],price:230000,img:"https://via.placeholder.com/800x1000?text=Hijab+3",created:202506},
  {id:7,name:"Gamis Syari G",category:"Gamis",color:["Blue"],sizes:["M","L","XL"],price:420000,img:"https://via.placeholder.com/800x1000?text=Gamis+2",created:202507},
  {id:8,name:"Dress Casual H",category:"Dress",color:["Red"],sizes:["M"],price:185000,img:"https://via.placeholder.com/800x1000?text=Dress+2",created:202405},
  {id:9,name:"Pashmina Simple I",category:"Hijab",color:["Black"],sizes:["S","M"],price:90000,img:"https://via.placeholder.com/800x1000?text=Hijab+4",created:202503},
  {id:10,name:"Setelan Wanita J",category:"Setelan",color:["Blue"],sizes:["M","L"],price:290000,img:"https://via.placeholder.com/800x1000?text=Setelan+1",created:202406},
  {id:11,name:"Hijab Premium K",category:"Hijab",color:["Blue"],sizes:["M"],price:350000,img:"https://via.placeholder.com/800x1000?text=Hijab+5",created:202508},
  {id:12,name:"Gamis Remaja L",category:"Gamis",color:["Pink"],sizes:["S","M"],price:210000,img:"https://via.placeholder.com/800x1000?text=Gamis+3",created:202410},
  {id:13,name:"Dress Pesta M",category:"Dress",color:["Gold"],sizes:["M","L"],price:580000,img:"https://via.placeholder.com/800x1000?text=Dress+3",created:202509},
  {id:14,name:"Hijab Instan N",category:"Hijab",color:["White"],sizes:["S","M","L"],price:120000,img:"https://via.placeholder.com/800x1000?text=Hijab+6",created:202411},
  {id:15,name:"Setelan Santai O",category:"Setelan",color:["Green"],sizes:["L","XL"],price:240000,img:"https://via.placeholder.com/800x1000?text=Setelan+2",created:202404},
  {id:16,name:"Pashmina Motif P",category:"Hijab",color:["Blue"],sizes:["S","M"],price:220000,img:"https://via.placeholder.com/800x1000?text=Hijab+7",created:202412},
  {id:17,name:"Gamis Dewasa Q",category:"Gamis",color:["Blue"],sizes:["M","L"],price:330000,img:"https://via.placeholder.com/800x1000?text=Gamis+4",created:202501},
  {id:18,name:"Dress Anak R",category:"Dress",color:["Blue"],sizes:["S"],price:90000,img:"https://via.placeholder.com/800x1000?text=Dress+4",created:202402},
  {id:19,name:"Hijab Soft S",category:"Hijab",color:["Cream"],sizes:["M"],price:175000,img:"https://via.placeholder.com/800x1000?text=Hijab+8",created:202403},
  {id:20,name:"Setelan Formal T",category:"Setelan",color:["Black"],sizes:["L","XL"],price:390000,img:"https://via.placeholder.com/800x1000?text=Setelan+3",created:202401}
];

/* =========================
   State & DOM refs
   ========================= */
const state = {
  filters: { categories: new Set(), colors: new Set(), sizes: new Set(), maxPrice: Math.max(...products.map(p=>p.price)) },
  sort: 'default',
  perPage: 9,
  page: 1,
  filtered: [...products]
};

const categoryListEl = document.getElementById('categoryList');
const colorListEl = document.getElementById('colorList');
const sizeListEl = document.getElementById('sizeList');
const productGridEl = document.getElementById('productGrid');
const paginationEl = document.getElementById('pagination');
const resultTextEl = document.getElementById('resultText');
const totalCountEl = document.getElementById('totalCount');
const priceRangeEl = document.getElementById('priceRange');
const priceLabelEl = document.getElementById('priceLabel');
const sortSelect = document.getElementById('sortSelect');
const perPageSelect = document.getElementById('perPageSelect');

/* =========================
   Helpers
   ========================= */
function unique(arr,key){
  const s = new Set();
  arr.forEach(item => {
    if(Array.isArray(item[key])) item[key].forEach(v=>s.add(v));
    else s.add(item[key]);
  });
  return [...s];
}
function fmt(n){ return new Intl.NumberFormat('id-ID').format(n); }

/* =========================
   Build filter UI (same visual tone)
   ========================= */
function buildFilters(){
  // categories
  const cats = unique(products,'category').sort();
  categoryListEl.innerHTML = '';
  cats.forEach(c=>{
    const id = 'cat-'+c.replace(/\s+/g,'');
    const label = document.createElement('label');
    label.className = 'inline';
    label.innerHTML = `<input type="checkbox" data-val="${c}" id="${id}"> ${c}`;
    categoryListEl.appendChild(label);
  });

  // colors
  const colors = unique(products,'color').sort();
  colorListEl.innerHTML = '';
  colors.forEach(c=>{
    const id = 'col-'+c.replace(/\s+/g,'');
    const colorDot = `<span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:8px;border:1px solid #ddd;background:${(c.toLowerCase()==='white'?'#fff':c.toLowerCase())};vertical-align:middle"></span>`;
    const label = document.createElement('label');
    label.className = 'inline';
    label.innerHTML = `<input type="checkbox" data-val="${c}" id="${id}"> ${colorDot} ${c}`;
    colorListEl.appendChild(label);
  });

  // sizes
  const sizes = unique(products,'sizes').sort((a,b)=>{
    const order = ['XS','S','M','L','XL','XXL'];
    return (order.indexOf(a)-order.indexOf(b)) || a.localeCompare(b);
  });
  sizeListEl.innerHTML = '';
  sizes.forEach(s => {
    const id = 'size-'+s;
    const label = document.createElement('label');
    label.className = 'inline';
    label.innerHTML = `<input type="checkbox" data-val="${s}" id="${id}"> ${s}`;
    sizeListEl.appendChild(label);
  });

  // price range init
  const maxP = Math.max(...products.map(p=>p.price));
  priceRangeEl.max = maxP;
  priceRangeEl.value = maxP;
  priceLabelEl.textContent = fmt(maxP);
  state.filters.maxPrice = maxP;
}

/* =========================
   Apply filters & sort
   ========================= */
function applyFilters(){
  let list = products.filter(p => p.price <= state.filters.maxPrice);

  if(state.filters.categories.size){
    list = list.filter(p => state.filters.categories.has(p.category));
  }
  if(state.filters.colors.size){
    list = list.filter(p => p.color.some(c=>state.filters.colors.has(c)));
  }
  if(state.filters.sizes.size){
    list = list.filter(p => p.sizes.some(s=>state.filters.sizes.has(s)));
  }

  // sort
  if(state.sort === 'price-asc') list.sort((a,b)=>a.price-b.price);
  else if(state.sort === 'price-desc') list.sort((a,b)=>b.price-a.price);
  else if(state.sort === 'newest') list.sort((a,b)=>b.created - a.created);
  else list.sort((a,b)=>a.id - b.id);

  state.filtered = list;
  state.page = 1;
  render();
}

/* =========================
   Render products & pagination
   ========================= */
function render(){
  const list = state.filtered;
  totalCountEl.textContent = list.length;
  resultTextEl.textContent = `Menampilkan ${list.length} produk`;

  const per = state.perPage;
  const totalPages = Math.max(1, Math.ceil(list.length / per));
  if(state.page > totalPages) state.page = totalPages;

  const start = (state.page - 1) * per;
  const items = list.slice(start, start + per);

    productGridEl.innerHTML = '';
  if(!items.length){
    productGridEl.innerHTML = `
      <div style="grid-column:1/-1;padding:24px;text-align:center;color:var(--muted)">
        Tidak ada produk yang sesuai filter.
      </div>`;
  } else {
    items.forEach(p => {
      const card = document.createElement('div');
      card.className = 'card';
      card.innerHTML = `
        <div class="thumb" style="background-image:url('${p.img}')"></div>
        <div class="card-body">
          <h3 class="product-title">${p.name}</h3>
          <p class="product-meta">${p.category} • ${p.sizes.join(', ')} • ${p.color.join(', ')}</p>
          
          <div class="product-footer">
            <span class="price">Rp ${fmt(p.price)}</span>
            <div class="actions">
              <a href="http://localhost/fatimah-collection/pages/product_detail.php?id=${p.id}" class="btn-view">
  Lihat Produk
</a>

              <button class="btn-add" onclick="addCart(${p.id}, this)">Tambahkan Keranjang</button>
            </div>
          </div>
        </div>
      `;
      productGridEl.appendChild(card);
    });
  }
  // pagination
  renderPagination(totalPages);
}

/* Pagination UI */
function renderPagination(totalPages){
  paginationEl.innerHTML = '';
  const createBtn = (label, page, active=false, disabled=false) => {
    const b = document.createElement('button');
    b.className = 'page-btn' + (active? ' active' : '');
    b.textContent = label;
    b.disabled = !!disabled;
    b.addEventListener('click', ()=> {
      state.page = page;
      render();
      window.scrollTo({top:200,behavior:'smooth'});
    });
    return b;
  };

  paginationEl.appendChild(createBtn('‹', Math.max(1, state.page-1), false, state.page===1));

  const maxButtons = 7;
  let start = Math.max(1, state.page - 3);
  let end = Math.min(totalPages, start + maxButtons - 1);
  if(end - start < maxButtons - 1) start = Math.max(1, end - maxButtons + 1);

  for(let i=start;i<=end;i++){
    paginationEl.appendChild(createBtn(i, i, state.page===i));
  }

  paginationEl.appendChild(createBtn('›', Math.min(totalPages, state.page+1), false, state.page===totalPages));
}

/* =========================
   UI Events
   ========================= */
function attachEvents(){
  // category changes (event delegation)
  categoryListEl.addEventListener('change', e=>{
    if(e.target.matches('input[type="checkbox"]')){
      const v = e.target.dataset.val;
      e.target.checked ? state.filters.categories.add(v) : state.filters.categories.delete(v);
    }
  });

  colorListEl.addEventListener('change', e=>{
    if(e.target.matches('input[type="checkbox"]')){
      const v = e.target.dataset.val;
      e.target.checked ? state.filters.colors.add(v) : state.filters.colors.delete(v);
    }
  });

  sizeListEl.addEventListener('change', e=>{
    if(e.target.matches('input[type="checkbox"]')){
      const v = e.target.dataset.val;
      e.target.checked ? state.filters.sizes.add(v) : state.filters.sizes.delete(v);
    }
  });

  priceRangeEl.addEventListener('input', e=>{
    priceLabelEl.textContent = fmt(Number(e.target.value));
  });
  priceRangeEl.addEventListener('change', e=>{
    state.filters.maxPrice = Number(e.target.value);
  });

  document.getElementById('applyBtn').addEventListener('click', ()=> applyFilters());
  document.getElementById('resetBtn').addEventListener('click', ()=>{
    // reset inputs
    document.querySelectorAll('aside.sidebar input[type="checkbox"]').forEach(i=>i.checked=false);
    state.filters.categories.clear(); state.filters.colors.clear(); state.filters.sizes.clear();
    priceRangeEl.value = Math.max(...products.map(p=>p.price));
    state.filters.maxPrice = Number(priceRangeEl.value);
    priceLabelEl.textContent = fmt(state.filters.maxPrice);
    sortSelect.value = 'default';
    perPageSelect.value = 9;
    state.sort = 'default'; state.perPage = 9; state.page = 1;
    applyFilters();
  });

  sortSelect.addEventListener('change', e=>{
    state.sort = e.target.value;
    applyFilters();
  });

  perPageSelect.addEventListener('change', e=>{
    state.perPage = Number(e.target.value);
    state.page = 1;
    render();
  });

  // small mobile filter button (if desired)
  document.getElementById('openFiltersMobile').addEventListener('click', ()=>{
    const s = document.getElementById('sidebarFilters');
    s.style.display = (s.style.display === 'none' || !s.style.display) ? 'block' : 'none';
  });
}

/* =========================
   Small actions
   ========================= */
function viewDetail(id){
  const p = products.find(x=>x.id===id);
  alert(`${p.name}\nHarga: Rp ${fmt(p.price)}\nKategori: ${p.category}`);
}
function addCart(id, btn){
  btn.textContent = 'Added';
  btn.disabled = true;
  setTimeout(()=>{ btn.textContent='Add'; btn.disabled=false; }, 900);
}

/* =========================
   Init
   ========================= */
function init(){
  buildFilters();
  attachEvents();
  applyFilters();
  document.getElementById('year').textContent = new Date().getFullYear();
}
init();
</script>
</body>
</html>


