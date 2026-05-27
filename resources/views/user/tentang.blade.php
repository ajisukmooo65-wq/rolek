<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>Tentang Kami | Rolex Istimewa - Kurator Kemewahan Sejati</title>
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

    /* Hero Tentang */
    .page-hero {
      background: linear-gradient(135deg, #1e1b16 0%, #0a0908 100%);
      padding: 100px 0 80px;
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

    /* Main content */
    .about-section {
      padding: 80px 0;
      border-bottom: 1px solid var(--border-dim);
    }
    .about-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 60px;
      align-items: center;
    }
    .about-text {
      flex: 1.2;
    }
    .about-text h2 {
      font-size: 42px;
      margin-bottom: 24px;
      position: relative;
      display: inline-block;
    }
    .about-text h2:after {
      content: '';
      display: block;
      width: 70px;
      height: 2px;
      background: var(--gold);
      margin-top: 12px;
    }
    .about-text p {
      font-size: 17px;
      line-height: 1.7;
      color: #ccc6b9;
      margin-bottom: 24px;
    }
    .about-stats {
      display: flex;
      gap: 40px;
      margin-top: 30px;
    }
    .stat-item {
      text-align: left;
    }
    .stat-number {
      font-size: 42px;
      font-weight: 700;
      color: var(--gold);
      font-family: 'Cormorant Garamond', serif;
    }
    .stat-label {
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #a7a298;
    }
    .about-image {
      flex: 0.9;
      background: linear-gradient(145deg, #1f1c18, #12100e);
      border-radius: 32px;
      padding: 40px;
      text-align: center;
      border: 1px solid var(--border-dim);
    }
    .about-image i {
      font-size: 120px;
      color: var(--gold);
      opacity: 0.8;
    }

    /* Misi & Visi */
    .mission-vision {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      margin-top: 40px;
    }
    .mv-card {
      flex: 1;
      background: var(--card-bg);
      border-radius: 28px;
      padding: 40px 32px;
      border: 1px solid var(--border-dim);
      transition: 0.3s;
    }
    .mv-card:hover {
      border-color: var(--gold-light);
      transform: translateY(-5px);
    }
    .mv-card i {
      font-size: 48px;
      color: var(--gold);
      margin-bottom: 24px;
    }
    .mv-card h3 {
      font-size: 28px;
      margin-bottom: 16px;
    }
    .mv-card p {
      color: #b9b5aa;
      line-height: 1.6;
    }

    /* Tim Kurator */
    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 40px;
      margin-top: 50px;
    }
    .team-card {
      background: var(--card-bg);
      border-radius: 28px;
      text-align: center;
      padding: 40px 20px 30px;
      border: 1px solid var(--border-dim);
      transition: 0.3s;
    }
    .team-card:hover {
      border-color: var(--gold);
    }
    .avatar {
      width: 120px;
      height: 120px;
      background: linear-gradient(135deg, #2a2824, #1a1814);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 24px;
      border: 2px solid var(--gold);
    }
    .avatar i {
      font-size: 58px;
      color: var(--gold);
    }
    .team-card h4 {
      font-size: 24px;
      margin-bottom: 6px;
    }
    .team-role {
      color: var(--gold);
      font-size: 14px;
      letter-spacing: 1px;
      margin-bottom: 16px;
    }
    .team-desc {
      font-size: 14px;
      color: #b9b5aa;
      line-height: 1.5;
    }

    /* Sertifikat & Keaslian */
    .authenticity {
      background: linear-gradient(120deg, #12100e, #0a0908);
      border-radius: 48px;
      padding: 60px 48px;
      margin: 40px 0;
      text-align: center;
      border: 1px solid var(--gold);
    }
    .authenticity h3 {
      font-size: 36px;
      margin-bottom: 20px;
    }
    .authenticity p {
      max-width: 700px;
      margin: 0 auto 30px;
      color: #ccc6b9;
    }
    .badge-list {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 40px;
    }
    .badge-item {
      display: flex;
      align-items: center;
      gap: 12px;
      background: rgba(199, 162, 59, 0.1);
      padding: 12px 24px;
      border-radius: 60px;
      backdrop-filter: blur(4px);
    }
    .badge-item i {
      font-size: 28px;
      color: var(--gold);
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
      .page-hero h1 {
        font-size: 42px;
      }
      .container {
        padding: 0 24px;
      }
      .about-grid {
        flex-direction: column;
      }
      .mission-vision {
        flex-direction: column;
      }
      .authenticity {
        padding: 40px 24px;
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
        <li><a href="#collection">Koleksi</a></li>
        <li><a href="#" class="active">Tentang Kami</a></li>
        <li><a href="#kontak">Kontak</a></li>
      </ul>
    </div>
  </div>
</header>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="#">Beranda</a> / Tentang Kami</div>
    <h1>Lebih dari sekadar <span>jam mewah</span><br>Kisah & Dedikasi</h1>
  </div>
</section>

<main>
  <!-- filosofi utama -->
  <div class="about-section">
    <div class="container">
      <div class="about-grid">
        <div class="about-text">
          <h2>Kurator Keanggunan Abadi</h2>
          <p>Rolex Istimewa lahir dari hasrat terhadap presisi Swiss dan apresiasi mendalam terhadap warisan horologi. Kami bukan sekadar penjual jam tangan — kami adalah penjaga mimpi para kolektor sejati. Setiap arloji yang kami pilih telah melewati kurasi ketat, mulai dari keaslian, kondisi, hingga nilai sejarahnya.</p>
          <p>Bekerja sama dengan jaringan tersertifikasi internasional, kami menghadirkan Rolex original dengan garansi penuh. Dari koleksi vintage langka hingga model kontemporer paling ikonik, setiap potongan memiliki cerita yang layak dikenang seumur hidup.</p>
          <div class="about-stats">
            <div class="stat-item">
              <div class="stat-number">10+</div>
              <div class="stat-label">Tahun Pengalaman</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">500+</div>
              <div class="stat-label">Kolektor Puas</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">100%</div>
              <div class="stat-label">Keaslian Terjamin</div>
            </div>
          </div>
        </div>
        <div class="about-image">
          <i class="fas fa-clock"></i>
          <i class="fas fa-gem" style="font-size: 70px; margin-top: 20px; display: block;"></i>
          <p style="margin-top: 24px; font-style: italic;">"Setiap detik bernilai mahkota"</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Misi & Visi -->
  <div class="about-section" style="padding-top: 0;">
    <div class="container">
      <div class="mission-vision">
        <div class="mv-card">
          <i class="fas fa-eye"></i>
          <h3>Visi Kami</h3>
          <p>Menjadi rujukan utama bagi pecinta Rolex di Asia Tenggara yang menginginkan pengalaman berbelanja jam tangan mewah dengan standar white glove service, transparansi penuh, dan akses ke koleksi paling eksklusif.</p>
        </div>
        <div class="mv-card">
          <i class="fas fa-bullseye"></i>
          <h3>Misi Kami</h3>
          <p>Memberikan kepercayaan melalui sertifikasi keaslian multilayer, layanan purna jual seumur hidup, serta kurasi tanpa kompromi. Setiap jam tangan yang keluar dari butik kami adalah mahakarya yang terawat sempurna.</p>
        </div>
        <div class="mv-card">
          <i class="fas fa-hand-sparkles"></i>
          <h3>Nilai Utama</h3>
          <p>Integritas, eksklusivitas, dan hasrat terhadap craftsmanship. Kami tidak menjual jam tangan — kami merayakan warisan waktu.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Tim Kurator -->
  <div class="about-section">
    <div class="container">
      <h2 style="font-size: 42px; text-align: center; margin-bottom: 20px;">Para Kurator <span style="color: var(--gold);">Istimewa</span></h2>
      <p style="text-align: center; max-width: 700px; margin: 0 auto 40px; color: #b9b5aa;">Dibalik setiap Rolex yang kami hadirkan, ada tim ahli yang memastikan keaslian, kualitas, dan cerita yang tersimpan.</p>
      <div class="team-grid">
        <div class="team-card">
          <div class="avatar"><i class="fas fa-user-tie"></i></div>
          <h4>Alexander Wijaya</h4>
          <div class="team-role">HEAD CURATOR & FOUNDER</div>
          <div class="team-desc">Lebih dari 15 tahun dalam dunia horologi mewah, mantan kepala kurasi di Geneva Watch Auctions.</div>
        </div>
        <div class="team-card">
          <div class="avatar"><i class="fas fa-gem"></i></div>
          <h4>Isabella Marchetti</h4>
          <div class="team-role">AUTHENTICITY SPECIALIST</div>
          <div class="team-desc">Bersertifikat Rolex Service Center, ahli verifikasi komponen dan keaslian pergerakan.</div>
        </div>
        <div class="team-card">
          <div class="avatar"><i class="fas fa-chart-line"></i></div>
          <h4>Michael Hartono</h4>
          <div class="team-role">COLLECTOR LIAISON</div>
          <div class="team-desc">Menghubungkan kolektor privat dengan koleksi paling langka dari seluruh dunia.</div>
        </div>
        <div class="team-card">
          <div class="avatar"><i class="fas fa-shield-alt"></i></div>
          <h4>Claudia Santoso</h4>
          <div class="team-role">CUSTOMER EXPERIENCE</div>
          <div class="team-desc">Memastikan setiap pembelian mendapatkan layanan white glove & after-sales eksklusif.</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Sertifikat & Keaslian -->
  <div class="container">
    <div class="authenticity">
      <h3><i class="fas fa-certificate"></i> Keaslian yang <span style="color: var(--gold);">Tak Terbantahkan</span></h3>
      <p>Setiap jam tangan Rolex yang kami jual dilengkapi dengan sertifikat keaslian internasional, garansi resmi, serta layanan verifikasi oleh Rolex authorized specialist. Kami tidak pernah menjual replika atau modifikasi — hanya keaslian penuh.</p>
      <div class="badge-list">
        <div class="badge-item"><i class="fas fa-check-circle"></i> <span>Garansi 2 Tahun</span></div>
        <div class="badge-item"><i class="fas fa-file-alt"></i> <span>Sertifikat Original</span></div>
        <div class="badge-item"><i class="fas fa-box"></i> <span>Box & Paper Lengkap</span></div>
        <div class="badge-item"><i class="fas fa-truck-fast"></i> <span>Pengiriman Asuransi Penuh</span></div>
      </div>
    </div>
  </div>

  <!-- Testimonial singkat -->
  <div class="about-section" style="background: #0c0b09; border-radius: 48px; margin: 20px 40px 40px; padding: 60px 40px;">
    <div class="container" style="text-align: center;">
      <i class="fas fa-quote-left" style="font-size: 48px; color: var(--gold); opacity: 0.5;"></i>
      <p style="font-size: 24px; font-family: 'Cormorant Garamond', serif; max-width: 800px; margin: 20px auto;">"Saya telah membeli 3 Rolex dari Rolex Istimewa. Keaslian terjamin, pelayanan luar biasa, dan kurasi koleksinya selalu yang terbaik. Sungguh partner tepercaya bagi kolektor sejati."</p>
      <p style="margin-top: 20px; font-weight: 600;">— Andreas Lim, Kolektor & Pebisnis</p>
    </div>
  </div>
</main>

<footer id="kontak">
  <div class="container">
    <p><i class="fas fa-crown"></i> ROLEX ISTIMEWA BOUTIQUE | Jalan Kemewahan No. 88, Jakarta | +62 812 3456 7890</p>
    <p style="margin-top: 12px;">Email: concierge@roleksistimewa.com | Buka setiap hari 10:00 - 20:00 WIB</p>
    <p style="margin-top: 12px;">© 2025 Rolex Istimewa — Official Partner of Prestige Timepieces. All trademarks belong to their respective owners.</p>
  </div>
</footer>

<script>
  // Smooth scroll untuk navigasi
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
  // Active menu highlight (simulasi)
  const currentPage = "tentang";
  if(currentPage === "tentang") {
    document.querySelectorAll('.nav-links a').forEach(link => {
      if(link.innerText.toLowerCase().includes("tentang")) link.classList.add('active');
    });
  }
</script>
</body>
</html>