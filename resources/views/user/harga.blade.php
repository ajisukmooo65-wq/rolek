<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>Harga & Koleksi | Rolex Istimewa - Butik Kemewahan Sejati</title>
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

    :root {
      --gold: #c7a23b;
      --gold-light: #e2c174;
      --dark-bg: #0f0e0c;
      --card-bg: #181612;
      --border-dim: #2a2824;
    }

    h1, h2, h3, .logo, .nav-links a {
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

    /* Hero halaman harga */
    .page-hero {
      background: linear-gradient(135deg, #1e1b16 0%, #0a0908 100%);
      padding: 90px 0 70px;
      text-align: center;
      border-bottom: 1px solid var(--border-dim);
    }
    .page-hero h1 {
      font-size: 64px;
      font-weight: 500;
      letter-spacing: -0.5px;
    }
    .page-hero h1 span {
      color: var(--gold);
    }
    .page-hero .breadcrumb {
      margin-top: 20px;
      font-size: 14px;
      color: #b9b5aa;
      letter-spacing: 2px;
    }
    .page-hero .breadcrumb a {
      color: var(--gold);
      text-decoration: none;
    }
    .hero-sub {
      font-size: 18px;
      max-width: 600px;
      margin: 20px auto 0;
      color: #ccc6b9;
    }

    /* Filter & Koleksi */
    .filter-bar {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 16px;
      margin: 50px 0 40px;
    }
    .filter-btn {
      background: transparent;
      border: 1px solid var(--border-dim);
      padding: 10px 28px;
      border-radius: 40px;
      color: #e8e6e1;
      font-family: 'Inter', sans-serif;
      font-weight: 500;
      cursor: pointer;
      transition: 0.2s;
    }
    .filter-btn.active, .filter-btn:hover {
      background: var(--gold);
      color: #0a0908;
      border-color: var(--gold);
    }

    .collection-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
      gap: 32px;
      margin-bottom: 80px;
    }
    .watch-card {
      background: var(--card-bg);
      border-radius: 28px;
      border: 1px solid var(--border-dim);
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s;
    }
    .watch-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 25px 35px -12px rgba(0,0,0,0.4);
      border-color: rgba(199,162,59,0.3);
    }
    .card-img {
      height: 260px;
      background: #12100e;
      display: flex;
      align-items: center;
      justify-content: center;
      border-bottom: 1px solid var(--border-dim);
      position: relative;
    }
    .card-img i {
      font-size: 110px;
      color: var(--gold);
      opacity: 0.85;
      transition: 0.3s;
    }
    .watch-card:hover .card-img i {
      transform: scale(1.02);
      color: var(--gold-light);
    }
    .watch-badge {
      position: absolute;
      top: 16px;
      right: 16px;
      background: rgba(0,0,0,0.7);
      backdrop-filter: blur(4px);
      padding: 5px 12px;
      border-radius: 50px;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 1px;
      color: var(--gold);
      border: 1px solid rgba(199,162,59,0.3);
    }
    .card-content {
      padding: 24px 24px 30px;
    }
    .watch-title {
      font-size: 24px;
      font-weight: 600;
      font-family: 'Cormorant Garamond', serif;
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      flex-wrap: wrap;
      margin-bottom: 8px;
    }
    .watch-ref {
      font-size: 13px;
      color: #8e887c;
      font-family: 'Inter', sans-serif;
      font-weight: 400;
      letter-spacing: 0.5px;
    }
    .watch-desc {
      font-size: 14px;
      color: #bcb7a8;
      margin: 12px 0 18px;
      line-height: 1.5;
    }
    .price-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-top: 1px solid var(--border-dim);
      padding-top: 18px;
      margin-top: 8px;
    }
    .price {
      font-size: 24px;
      font-weight: 700;
      color: var(--gold);
      letter-spacing: -0.3px;
    }
    .price small {
      font-size: 13px;
      font-weight: 400;
      color: #8e887c;
    }
    .btn-detail {
      background: none;
      border: 1px solid var(--gold);
      padding: 8px 20px;
      border-radius: 50px;
      color: var(--gold);
      font-weight: 500;
      transition: 0.2s;
      cursor: pointer;
      font-size: 13px;
    }
    .btn-detail:hover {
      background: var(--gold);
      color: #0a0908;
    }

    /* Harga referensi disclaimer */
    .price-note {
      background: var(--card-bg);
      border-radius: 24px;
      padding: 24px 32px;
      margin: 20px 0 60px;
      text-align: center;
      border: 1px solid var(--border-dim);
      font-size: 13px;
      color: #b9b5aa;
    }

    footer {
      background: #080706;
      text-align: center;
      padding: 40px 0;
      margin-top: 20px;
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
      .page-hero h1 {
        font-size: 42px;
      }
      .container {
        padding: 0 24px;
      }
      .collection-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

<header>
  <div class="container">
    <div class="navbar">
      <div class="logo">ROLEX<span>ISTIMEWA</span></div>
      <ul class="nav-links">
        <li><a href="#">Beranda</a></li>
        <li><a href="#" class="active">Koleksi & Harga</a></li>
        <li><a href="#">Tentang Kami</a></li>
        <li><a href="#">Kontak</a></li>
      </ul>
    </div>
  </div>
</header>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="#">Beranda</a> / Koleksi & Harga</div>
    <h1>Koleksi <span>Eksklusif</span> & Harga</h1>
    <div class="hero-sub">Setiap arloji memiliki cerita, keaslian, dan nilai investasi. Simak koleksi terbaru Rolex dengan harga referensi resmi.</div>
  </div>
</section>

<main>
  <div class="container">
    <!-- Filter Koleksi -->
    <div class="filter-bar">
      <button class="filter-btn active" data-filter="all">Semua Model</button>
      <button class="filter-btn" data-filter="Submariner">Submariner</button>
      <button class="filter-btn" data-filter="Daytona">Daytona</button>
      <button class="filter-btn" data-filter="Datejust">Datejust</button>
      <button class="filter-btn" data-filter="GMT-Master">GMT-Master II</button>
      <button class="filter-btn" data-filter="Day-Date">Day-Date</button>
    </div>

    <!-- Grid daftar jam beserta harga -->
    <div class="collection-grid" id="watchesGrid">
      <!-- Data akan diisi oleh javascript (array objek) agar mudah dikelola -->
    </div>

    <div class="price-note">
      <i class="fas fa-info-circle" style="color: var(--gold); margin-right: 8px;"></i>
      Harga yang tertera merupakan harga referensi OTR (On The Road) untuk jam tangan baru dengan sertifikat original Rolex dan garansi internasional. Harga dapat berubah sewaktu-waktu sesuai ketersediaan & kebijakan butik.
    </div>
  </div>

  <!-- Testimoni mini -->
  <div style="background: #0c0b09; border-radius: 48px; margin: 0 40px 60px 40px; padding: 40px 30px; text-align: center;">
    <div class="container">
      <i class="fas fa-chart-line" style="font-size: 40px; color: var(--gold); opacity: 0.7;"></i>
      <p style="font-size: 19px; font-family: 'Cormorant Garamond', serif; max-width: 750px; margin: 20px auto;">"Rolex Istimewa memberikan transparansi harga dan keaslian terpercaya. Saya mendapatkan Daytona Panda dengan harga kompetitif dan proses sangat profesional."</p>
      <p style="font-weight: 600;">— Arya W., Kolektor & Pebisnis</p>
    </div>
  </div>
</main>

<footer>
  <div class="container">
    <p><i class="fas fa-crown"></i> ROLEX ISTIMEWA BOUTIQUE | Jalan Kemewahan No. 88, Jakarta | +62 812 3456 7890</p>
    <p style="margin-top: 12px;">Email: concierge@roleksistimewa.com | Buka setiap hari 10:00 - 20:00 WIB</p>
    <p style="margin-top: 12px;">© 2025 Rolex Istimewa — Official Partner of Prestige Timepieces. Harga merupakan estimasi pasar terbaru.</p>
  </div>
</footer>

<script>
  // Data koleksi Rolex dengan harga (dalam Rupiah) dan kategori
  const watchCollection = [
    { name: "Submariner Date", reference: "126610LN", description: "Oystersteel, bezel keramik hitam, dial hitam legendaris, kedalaman 300m.", price: 189500000, category: "Submariner", badge: "Best Seller" },
    { name: "Submariner No Date", reference: "124060", description: "Desain ikonik tanpa jendela tanggal, simetris sempurna.", price: 172000000, category: "Submariner", badge: "Classic" },
    { name: "Daytona Oysterflex", reference: "116518LN", description: "Emas 18k kuning, dial hitam dengan aksen emas, tali Oysterflex.", price: 545000000, category: "Daytona", badge: "Exclusive" },
    { name: "Daytona 'Panda'", reference: "126500LN", description: "Dial putih kontras hitam, bezel cerachrom, kolektor paling dicari.", price: 498000000, category: "Daytona", badge: "Limited" },
    { name: "Datejust 41", reference: "126334", description: "Oystersteel & Rolesor, motif jubilee, dial biru romawi.", price: 185000000, category: "Datejust", badge: "Elegant" },
    { name: "Datejust 36", reference: "126200", description: "Klasik abadi, bezel halus, dial hijar palm motif.", price: 142000000, category: "Datejust", badge: "Trend" },
    { name: "GMT-Master II Batman", reference: "126710BLNR", description: "Bezel dua warna biru-hitam, GMT function, Oyster bracelet.", price: 368000000, category: "GMT-Master", badge: "Iconic" },
    { name: "GMT-Master II Pepsi", reference: "126710BLRO", description: "Bezel merah & biru yang fenomenal, kaliber 3285.", price: 412000000, category: "GMT-Master", badge: "Collector" },
    { name: "Day-Date 40", reference: "228238", description: "Emas kuning solid, dial hijau olive, presiden bracelet.", price: 725000000, category: "Day-Date", badge: "Presidential" },
    { name: "Day-Date 36 Platinum", reference: "128236", description: "Platinum murni, dial ice blue, tekstur fluted motif.", price: 1198000000, category: "Day-Date", badge: "Haute Joaillerie" }
  ];

  const gridContainer = document.getElementById('watchesGrid');
  const filterButtons = document.querySelectorAll('.filter-btn');

  // Fungsi untuk render kartu berdasarkan filter
  function renderWatches(filterValue = 'all') {
    let filtered = [];
    if (filterValue === 'all') {
      filtered = [...watchCollection];
    } else {
      filtered = watchCollection.filter(watch => watch.category === filterValue);
    }

    if (filtered.length === 0) {
      gridContainer.innerHTML = `<div style="grid-column:1/-1; text-align:center; padding:64px; background: var(--card-bg); border-radius: 48px;"><i class="fas fa-search" style="font-size:48px; color:var(--gold); margin-bottom:16px; display:block;"></i><h3 style="font-size:22px;">Tidak ditemukan koleksi</h3><p style="color:#bcb7a8">Coba filter kategori lain atau hubungi kurator kami.</p></div>`;
      return;
    }

    gridContainer.innerHTML = filtered.map(watch => {
      // format harga ke Rupiah
      const formattedPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(watch.price);
      return `
        <div class="watch-card" data-category="${watch.category}">
          <div class="card-img">
            <i class="fas fa-clock"></i>
            <div class="watch-badge">${watch.badge}</div>
          </div>
          <div class="card-content">
            <div class="watch-title">
              ${watch.name}
              <span class="watch-ref">${watch.reference}</span>
            </div>
            <div class="watch-desc">${watch.description}</div>
            <div class="price-row">
              <div class="price">${formattedPrice} <small>include pajak</small></div>
              <button class="btn-detail" data-name="${watch.name}" data-ref="${watch.reference}" data-price="${watch.price}">Tanya Detail</button>
            </div>
          </div>
        </div>
      `;
    }).join('');

    // attach event listeners ke tombol detail setelah render
    document.querySelectorAll('.btn-detail').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const watchName = btn.getAttribute('data-name');
        const watchRef = btn.getAttribute('data-ref');
        const rawPrice = parseInt(btn.getAttribute('data-price'));
        const priceIDR = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(rawPrice);
        alert(`✨ Informasi Eksklusif ✨\nModel: ${watchName} (${watchRef})\nHarga referensi: ${priceIDR}\n\nHubungi kurator kami +62 812 3456 7890 untuk ketersediaan & penawaran spesial.`);
      });
    });
  }

  // Filter aktif dan render
  let currentFilter = 'all';
  filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const filterValue = btn.getAttribute('data-filter');
      if (filterValue === currentFilter) return;
      currentFilter = filterValue;
      // update active class
      filterButtons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      renderWatches(filterValue);
    });
  });

  // Inisialisasi render
  renderWatches('all');

  // navigasi smooth untuk link (opsional)
  document.querySelectorAll('.nav-links a').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href && href !== '#' && href !== 'javascript:void(0)') {
        if (href.startsWith('#')) {
          e.preventDefault();
          const target = document.querySelector(href);
          if(target) target.scrollIntoView({ behavior: 'smooth' });
        }
      }
    });
  });

  // Highlight menu aktif untuk halaman harga
  const navItems = document.querySelectorAll('.nav-links a');
  navItems.forEach(link => {
    if(link.innerText.toLowerCase().includes("koleksi")) {
      link.classList.add('active');
    } else if(link.innerText.toLowerCase().includes("beranda")){
      link.classList.remove('active');
    }
  });
</script>
</body>
</html>