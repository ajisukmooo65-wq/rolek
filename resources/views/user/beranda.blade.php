<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>Rolex Timeless | Luxury Watch Boutique</title>
  <!-- Google Fonts & Font Awesome -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: #0a0908;
      color: #e8e6e1;
      scroll-behavior: smooth;
    }

    /* luxury gold palette */
    :root {
      --gold: #c7a23b;
      --gold-light: #e2c174;
      --dark-bg: #0f0e0c;
      --card-bg: #181612;
      --border-dim: #2a2824;
    }

    h1, h2, h3, .logo, .nav-links a, .price {
      font-family: 'Cormorant Garamond', serif;
      font-weight: 500;
    }

    .container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 0 40px;
    }

    /* header & nav */
    header {
      background: rgba(10, 9, 8, 0.92);
      backdrop-filter: blur(12px);
      position: sticky;
      top: 0;
      z-index: 100;
      border-bottom: 1px solid var(--border-dim);
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 0;
      flex-wrap: wrap;
    }

    .logo {
      font-size: 28px;
      letter-spacing: 2px;
      font-weight: 600;
    }
    .logo span {
      color: var(--gold);
      font-weight: 700;
    }

    .nav-links {
      display: flex;
      gap: 36px;
      list-style: none;
    }
    .nav-links a {
      text-decoration: none;
      color: #e8e6e1;
      font-size: 16px;
      letter-spacing: 1px;
      transition: 0.3s;
      font-weight: 500;
    }
    .nav-links a:hover, .nav-links a.active {
      color: var(--gold);
    }

    .cart-icon {
      position: relative;
      font-size: 22px;
      cursor: pointer;
    }
    .cart-count {
      position: absolute;
      top: -10px;
      right: -12px;
      background: var(--gold);
      color: #0a0908;
      font-size: 12px;
      font-weight: bold;
      border-radius: 50%;
      width: 20px;
      height: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: monospace;
    }

    /* Hero section */
    .hero {
      background: linear-gradient(135deg, #1e1b16 0%, #0a0908 100%);
      padding: 80px 0 100px;
      text-align: center;
      border-bottom: 1px solid #2a2824;
    }
    .hero h1 {
      font-size: 64px;
      font-weight: 500;
      letter-spacing: -0.5px;
    }
    .hero h1 span {
      color: var(--gold);
      font-weight: 700;
    }
    .hero p {
      max-width: 600px;
      margin: 24px auto 0;
      font-size: 18px;
      line-height: 1.5;
      color: #b9b5aa;
    }
    .hero .tagline {
      font-family: 'Cormorant Garamond', serif;
      font-size: 20px;
      font-style: italic;
      margin-top: 16px;
      letter-spacing: 2px;
    }

    /* product grid */
    .section-title {
      font-size: 42px;
      text-align: center;
      margin: 70px 0 40px;
      font-weight: 500;
      letter-spacing: 1px;
      position: relative;
      display: inline-block;
      width: 100%;
    }
    .section-title:after {
      content: '';
      display: block;
      width: 80px;
      height: 2px;
      background: var(--gold);
      margin: 12px auto 0;
    }

    .products-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 40px;
      margin-bottom: 80px;
    }

    .product-card {
      background: var(--card-bg);
      border-radius: 24px;
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s;
      border: 1px solid #2a2824;
      backdrop-filter: blur(2px);
    }
    .product-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 35px -12px rgba(0,0,0,0.6);
      border-color: var(--gold-light);
    }
    .product-img {
      width: 100%;
      height: 280px;
      background: #1f1c18;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }
    .product-img img {
      max-width: 85%;
      max-height: 85%;
      object-fit: contain;
      filter: drop-shadow(0 8px 12px rgba(0,0,0,0.3));
      transition: 0.2s;
    }
    .badge {
      position: absolute;
      top: 16px;
      left: 16px;
      background: var(--gold);
      color: #0a0908;
      font-size: 12px;
      font-weight: bold;
      padding: 4px 12px;
      border-radius: 40px;
      letter-spacing: 0.5px;
    }
    .product-info {
      padding: 24px 20px 28px;
    }
    .product-title {
      font-size: 22px;
      font-weight: 600;
      margin-bottom: 6px;
      font-family: 'Cormorant Garamond', serif;
    }
    .product-sub {
      font-size: 13px;
      color: #a7a298;
      letter-spacing: 1px;
      margin-bottom: 16px;
      text-transform: uppercase;
    }
    .price {
      font-size: 28px;
      font-weight: 600;
      color: var(--gold);
      margin: 16px 0 20px;
      font-family: 'Inter', monospace;
    }
    .btn-add {
      background: transparent;
      border: 1.5px solid var(--gold);
      color: var(--gold);
      padding: 12px 0;
      width: 100%;
      font-weight: 600;
      font-size: 15px;
      border-radius: 40px;
      cursor: pointer;
      transition: 0.25s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      font-family: inherit;
    }
    .btn-add:hover {
      background: var(--gold);
      color: #0a0908;
      border-color: var(--gold);
    }

    /* Featured brand story */
    .brand-story {
      background: #12100e;
      margin: 40px 0 60px;
      padding: 70px 0;
      border-top: 1px solid #2a2824;
      border-bottom: 1px solid #2a2824;
    }
    .story-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 50px;
      align-items: center;
      justify-content: space-between;
    }
    .story-text {
      flex: 1.2;
    }
    .story-text h3 {
      font-size: 38px;
      font-weight: 500;
      margin-bottom: 20px;
      font-family: 'Cormorant Garamond', serif;
    }
    .story-text h3 span {
      color: var(--gold);
    }
    .story-text p {
      font-size: 17px;
      line-height: 1.6;
      color: #ccc6b9;
      margin-bottom: 20px;
    }
    .story-sign {
      font-style: italic;
      border-left: 3px solid var(--gold);
      padding-left: 20px;
      margin-top: 20px;
    }
    .story-img {
      flex: 0.8;
      text-align: center;
    }
    .story-img i {
      font-size: 140px;
      color: var(--gold);
      opacity: 0.7;
    }

    /* Cart Sidebar */
    .cart-overlay {
      position: fixed;
      top: 0;
      right: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.7);
      backdrop-filter: blur(5px);
      z-index: 200;
      visibility: hidden;
      opacity: 0;
      transition: 0.3s;
    }
    .cart-sidebar {
      position: fixed;
      top: 0;
      right: -450px;
      width: 420px;
      max-width: 90%;
      height: 100%;
      background: #11100e;
      border-left: 1px solid var(--gold);
      box-shadow: -5px 0 30px rgba(0,0,0,0.6);
      z-index: 201;
      transition: 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
      display: flex;
      flex-direction: column;
      padding: 30px 24px;
      font-family: 'Inter', sans-serif;
    }
    .cart-sidebar.open {
      right: 0;
    }
    .cart-overlay.active {
      visibility: visible;
      opacity: 1;
    }
    .cart-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid #2a2824;
      padding-bottom: 18px;
      margin-bottom: 24px;
    }
    .cart-header h3 {
      font-size: 28px;
      font-family: 'Cormorant Garamond', serif;
      letter-spacing: 1px;
    }
    .close-cart {
      font-size: 28px;
      cursor: pointer;
      color: #b9b5aa;
      transition: 0.2s;
    }
    .cart-items {
      flex: 1;
      overflow-y: auto;
      margin-bottom: 20px;
    }
    .cart-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      padding-bottom: 16px;
      border-bottom: 1px dashed #2a2824;
    }
    .cart-item-info h4 {
      font-size: 18px;
      margin-bottom: 4px;
    }
    .cart-item-price {
      color: var(--gold);
      font-weight: 600;
    }
    .cart-item-remove {
      color: #b47c2e;
      cursor: pointer;
      background: none;
      border: none;
      font-size: 20px;
    }
    .cart-total {
      font-size: 22px;
      font-weight: bold;
      border-top: 1px solid var(--gold);
      padding-top: 20px;
      display: flex;
      justify-content: space-between;
      margin-bottom: 24px;
    }
    .checkout-btn {
      background: var(--gold);
      border: none;
      width: 100%;
      padding: 14px;
      font-weight: bold;
      font-size: 18px;
      color: #0a0908;
      border-radius: 40px;
      cursor: pointer;
      transition: 0.2s;
      margin-bottom: 16px;
    }
    .empty-cart {
      text-align: center;
      padding: 40px 0;
      color: #a7a298;
    }

    footer {
      background: #080706;
      text-align: center;
      padding: 40px 0;
      margin-top: 60px;
      border-top: 1px solid #2a2824;
      font-size: 14px;
      color: #948e81;
    }

    @media (max-width: 800px) {
      .navbar {
        flex-direction: column;
        gap: 16px;
      }
      .nav-links {
        gap: 24px;
      }
      .hero h1 {
        font-size: 42px;
      }
      .container {
        padding: 0 24px;
      }
    }
    @media (max-width: 550px) {
      .products-grid {
        gap: 24px;
      }
    }
    button {
      background: none;
      border: none;
    }
  </style>
</head>
<body>

<header>
  <div class="container">
    <div class="navbar">
      <div class="logo">ROLEX<span>ISTIMEWA</span></div>
      <ul class="nav-links">
        <li><a href="#" class="active">Beranda</a></li>
        <li><a href="#products">Koleksi</a></li>
        <li><a href="#brand">Kisah Kami</a></li>
        <li><a href="#footer">Kontak</a></li>
      </ul>
      <div class="cart-icon" id="cartIcon">
        <i class="fas fa-shopping-bag"></i>
        <span class="cart-count" id="cartCount">0</span>
      </div>
    </div>
  </div>
</header>

<section class="hero">
  <div class="container">
    <h1>Keabadian <span>Berkelas</span><br>Rolex Istimewa</h1>
    <p>Setiap jam tangan Rolex adalah mahakarya presisi, kemewahan sejati, dan warisan tak tertandingi. Temukan koleksi eksklusif kami hanya untuk kolektor sejati.</p>
    <div class="tagline">“A crown for every achievement”</div>
  </div>
</section>

<div class="container" id="products">
  <h2 class="section-title">Koleksi Istimewa</h2>
  <div class="products-grid" id="productGrid"></div>
</div>

<section class="brand-story" id="brand">
  <div class="container">
    <div class="story-grid">
      <div class="story-text">
        <h3>Lebih dari <span>sebuah jam tangan</span><br>Simbol Prestise</h3>
        <p>Sejak 1905, Rolex telah mendefinisikan ulang standar horologi dunia. Setiap arloji yang keluar dari pabrik jenewa merupakan bukti dedikasi tanpa kompromi terhadap keunggulan teknis dan keindahan estetika. Kami bangga mempersembahkan koleksi Rolex original bersertifikat, dilengkapi garansi internasional dan keaslian terjamin.</p>
        <p>Rolex Istimewa bukan hanya toko — kami adalah kurator gaya hidup bagi mereka yang menghargai ketepatan, warisan, dan kemewahan abadi. Setiap pembelian Anda didampingi layanan purna jual eksklusif dan perawatan seumur hidup.</p>
        <div class="story-sign">
          <i class="fas fa-crown"></i> Crown Collection — Hanya untuk Anda yang mengerti nilai waktu.
        </div>
      </div>
      <div class="story-img">
        <i class="fas fa-clock"></i>
        <i class="fas fa-gem" style="font-size: 80px; margin-top: 20px; display: block;"></i>
      </div>
    </div>
  </div>
</section>

<footer id="footer">
  <div class="container">
    <p><i class="fas fa-crown"></i> ROLEX ISTIMEWA BOUTIQUE | Jalan Kemewahan No. 88, Jakarta | +62 812 3456 7890</p>
    <p style="margin-top: 12px;">© 2025 Rolex Istimewa — Official Partner of Prestige Timepieces. All trademarks belong to their respective owners.</p>
  </div>
</footer>

<!-- Cart Sidebar -->
<div class="cart-overlay" id="cartOverlay"></div>
<div class="cart-sidebar" id="cartSidebar">
  <div class="cart-header">
    <h3><i class="fas fa-shopping-cart"></i> Keranjang Anda</h3>
    <span class="close-cart" id="closeCartBtn">&times;</span>
  </div>
  <div class="cart-items" id="cartItemsList">
    <div class="empty-cart">Keranjang masih kosong.<br>Tambahkan jam Rolex impian Anda.</div>
  </div>
  <div class="cart-total" id="cartTotalDisplay">
    <span>Total</span><span id="totalPrice">Rp 0</span>
  </div>
  <button class="checkout-btn" id="checkoutBtn">Checkout Sekarang</button>
  <small style="text-align:center; display:block; color:#6b665c;">Pengiriman eksklusif & asuransi penuh</small>
</div>

<script>
  // Data produk Rolex dengan brand istimewa
  const products = [
    { id: 1, name: "Rolex Submariner Date", model: "M126610LN", price: 185000000, image: "https://purepng.com/public/uploads/large/purepng.com-rolex-watchrolexwatchluxury-watchjubilee-bracelet-631522932557mijhv.png", badge: "Best Seller", category: "Diver" },
    { id: 2, name: "Rolex Daytona", model: "M116500LN", price: 325000000, image: "https://purepng.com/public/uploads/large/purepng.com-rolex-watchrolex-watchluxury-watchgold-watch-631522932924sssxy.png", badge: "Ikonic", category: "Chronograph" },
    { id: 3, name: "Rolex Datejust 41", model: "M126334", price: 142000000, image: "https://purepng.com/public/uploads/large/purepng.com-rolex-watchrolexwatchluxury-watchjubilee-bracelet-631522932442rbyr0.png", badge: "Elegant", category: "Classic" },
    { id: 4, name: "Rolex GMT-Master II", model: "M126710BLRO", price: 219000000, image: "https://purepng.com/public/uploads/large/purepng.com-rolex-watchrolexwatchluxury-watchjubilee-bracelet-631522932302iwpzi.png", badge: "Pepsi", category: "Travel" },
    { id: 5, name: "Rolex Sky-Dweller", model: "M326934", price: 398000000, image: "https://purepng.com/public/uploads/large/purepng.com-rolex-watchrolexwatchluxury-watchjubilee-bracelet-6315229323032xsqp.png", badge: "Annual Calendar", category: "Complication" },
    { id: 6, name: "Rolex Yacht-Master 42", model: "M226659", price: 276000000, image: "https://purepng.com/public/uploads/large/purepng.com-rolex-watchrolexwatchluxury-watchjubilee-bracelet-631522932524rzjva.png", badge: "Nautica", category: "Sport" }
  ];

  // fallback jika gambar PNG tidak muncul, set alternate background? tapi gambar PNG cukup reliable, namun kita tambahkan backup warna gold emblem.
  // Untuk pengalaman, kita tetap pakai URL gambar Rolex high-res alternatif bila perlu, tapi disini kami gunakan purepng yang cukup ok.
  
  let cart = [];
  
  // Helper format Rupiah
  function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(amount);
  }
  
  // Render product grid
  function renderProducts() {
    const grid = document.getElementById('productGrid');
    if (!grid) return;
    grid.innerHTML = '';
    products.forEach(prod => {
      const card = document.createElement('div');
      card.className = 'product-card';
      card.innerHTML = `
        <div class="product-img">
          <img src="${prod.image}" alt="${prod.name}" loading="lazy" onerror="this.src='https://placehold.co/400x300/1f1c18/c7a23b?text=Rolex'">
          <div class="badge">${prod.badge}</div>
        </div>
        <div class="product-info">
          <div class="product-title">${prod.name}</div>
          <div class="product-sub">${prod.model} • ${prod.category}</div>
          <div class="price">${formatRupiah(prod.price)}</div>
          <button class="btn-add" data-id="${prod.id}"><i class="fas fa-shopping-bag"></i> Tambah ke Keranjang</button>
        </div>
      `;
      grid.appendChild(card);
    });
    // attach event listeners to all "add to cart" buttons
    document.querySelectorAll('.btn-add').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const id = parseInt(btn.getAttribute('data-id'));
        addToCart(id);
      });
    });
  }
  
  function addToCart(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    const existing = cart.find(item => item.id === productId);
    if (existing) {
      existing.quantity += 1;
    } else {
      cart.push({ ...product, quantity: 1 });
    }
    updateCartUI();
    animateCartIcon();
  }
  
  function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    updateCartUI();
  }
  
  function updateQuantity(productId, newQty) {
    const item = cart.find(i => i.id === productId);
    if (item) {
      if (newQty <= 0) {
        removeFromCart(productId);
      } else {
        item.quantity = newQty;
      }
    }
    updateCartUI();
  }
  
  function updateCartUI() {
    const cartCountSpan = document.getElementById('cartCount');
    const cartItemsContainer = document.getElementById('cartItemsList');
    const totalSpan = document.getElementById('totalPrice');
    
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartCountSpan.innerText = totalItems;
    
    if (cart.length === 0) {
      cartItemsContainer.innerHTML = '<div class="empty-cart">Keranjang masih kosong.<br>Tambahkan jam Rolex impian Anda.</div>';
      totalSpan.innerText = formatRupiah(0);
      return;
    }
    
    let cartHtml = '';
    let totalPrice = 0;
    cart.forEach(item => {
      const itemTotal = item.price * item.quantity;
      totalPrice += itemTotal;
      cartHtml += `
        <div class="cart-item">
          <div class="cart-item-info">
            <h4>${item.name}</h4>
            <div>${item.model}</div>
            <div class="cart-item-price">${formatRupiah(item.price)}</div>
            <div style="display:flex; gap: 12px; margin-top: 8px; align-items:center;">
              <button class="cart-qty-btn" data-id="${item.id}" data-dir="minus" style="background:#2a2824; color:gold; width:28px; border-radius:30px;">-</button>
              <span style="min-width: 28px; text-align:center;">${item.quantity}</span>
              <button class="cart-qty-btn" data-id="${item.id}" data-dir="plus" style="background:#2a2824; color:gold; width:28px; border-radius:30px;">+</button>
            </div>
          </div>
          <button class="cart-item-remove" data-id="${item.id}"><i class="fas fa-trash-alt"></i></button>
        </div>
      `;
    });
    cartItemsContainer.innerHTML = cartHtml;
    totalSpan.innerText = formatRupiah(totalPrice);
    
    // attach qty & remove events
    document.querySelectorAll('.cart-qty-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const id = parseInt(btn.getAttribute('data-id'));
        const dir = btn.getAttribute('data-dir');
        const item = cart.find(i => i.id === id);
        if (item) {
          let newQty = item.quantity;
          if (dir === 'plus') newQty++;
          if (dir === 'minus') newQty--;
          if (newQty >= 1) updateQuantity(id, newQty);
          else removeFromCart(id);
        }
      });
    });
    document.querySelectorAll('.cart-item-remove').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const id = parseInt(btn.getAttribute('data-id'));
        removeFromCart(id);
      });
    });
  }
  
  function animateCartIcon() {
    const icon = document.querySelector('.cart-icon i');
    if (icon) {
      icon.style.transform = 'scale(1.2)';
      setTimeout(() => { icon.style.transform = ''; }, 200);
    }
  }
  
  // Cart drawer logic
  const cartIconBtn = document.getElementById('cartIcon');
  const cartSidebar = document.getElementById('cartSidebar');
  const cartOverlay = document.getElementById('cartOverlay');
  const closeCartBtn = document.getElementById('closeCartBtn');
  
  function openCart() {
    cartSidebar.classList.add('open');
    cartOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
  function closeCart() {
    cartSidebar.classList.remove('open');
    cartOverlay.classList.remove('active');
    document.body.style.overflow = '';
  }
  cartIconBtn.addEventListener('click', openCart);
  closeCartBtn.addEventListener('click', closeCart);
  cartOverlay.addEventListener('click', closeCart);
  
  // Checkout
  const checkoutBtn = document.getElementById('checkoutBtn');
  checkoutBtn.addEventListener('click', () => {
    if (cart.length === 0) {
      alert("Keranjang Anda masih kosong. Silakan pilih jam Rolex istimewa terlebih dahulu.");
      return;
    }
    const totalQty = cart.reduce((s, i) => s + i.quantity, 0);
    alert(`Terima kasih telah berbelanja di Rolex Istimewa!\nPesanan Anda (${totalQty} item) akan segera diproses. Tim kami akan menghubungi via WhatsApp untuk konfirmasi pembayaran & pengiriman eksklusif.`);
    // Simulasi reset keranjang (opsional) tapi biar pengguna senang, kita bisa clear setelah checkout?
    // Tidak disarankan langsung clear, tapi untuk demo interaktif, kita beri opsi atau clear? Biarkan saja agar tidak merusak UX, namun karena ini demo, kita bisa tanya.
    if(confirm("Apakah Anda ingin mengosongkan keranjang setelah checkout? (Simulasi)")) {
      cart = [];
      updateCartUI();
      closeCart();
    }
  });
  
  // initial render and event
  renderProducts();
  updateCartUI();
  
  // smooth scroll for nav links
  document.querySelectorAll('.nav-links a').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href && href !== '#') {
        e.preventDefault();
        const target = document.querySelector(href);
        if(target) {
          target.scrollIntoView({ behavior: 'smooth' });
        }
      }
    });
  });
</script>
</body>
</html>