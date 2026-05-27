<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>Kontak Kami | Rolex Istimewa - Butik Kemewahan Sejati</title>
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

    /* Hero halaman kontak */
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

    /* Main kontak grid */
    .contact-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 50px;
      margin: 80px 0;
    }
    .contact-info {
      flex: 1;
      background: var(--card-bg);
      border-radius: 40px;
      padding: 48px 36px;
      border: 1px solid var(--border-dim);
    }
    .contact-info h2 {
      font-size: 36px;
      margin-bottom: 16px;
      position: relative;
      display: inline-block;
    }
    .contact-info h2:after {
      content: '';
      display: block;
      width: 60px;
      height: 2px;
      background: var(--gold);
      margin-top: 8px;
    }
    .info-detail {
      margin: 40px 0 30px;
    }
    .info-item {
      display: flex;
      align-items: center;
      gap: 18px;
      margin-bottom: 32px;
    }
    .info-item i {
      font-size: 28px;
      color: var(--gold);
      width: 40px;
      text-align: center;
    }
    .info-item h4 {
      font-size: 20px;
      font-weight: 600;
      margin-bottom: 6px;
    }
    .info-item p, .info-item a {
      color: #bcb7a8;
      text-decoration: none;
      font-size: 15px;
      transition: 0.2s;
    }
    .info-item a:hover {
      color: var(--gold);
    }
    .social-links {
      display: flex;
      gap: 24px;
      margin-top: 40px;
    }
    .social-links a {
      background: #26231e;
      width: 48px;
      height: 48px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--gold);
      font-size: 22px;
      transition: 0.3s;
      border: 1px solid var(--border-dim);
    }
    .social-links a:hover {
      background: var(--gold);
      color: #0a0908;
      transform: translateY(-4px);
    }

    /* Form kontak */
    .contact-form {
      flex: 1.2;
      background: var(--card-bg);
      border-radius: 40px;
      padding: 48px 36px;
      border: 1px solid var(--border-dim);
    }
    .contact-form h3 {
      font-size: 32px;
      margin-bottom: 28px;
      font-family: 'Cormorant Garamond', serif;
    }
    .form-group {
      margin-bottom: 24px;
    }
    input, textarea, select {
      width: 100%;
      background: #13110e;
      border: 1px solid var(--border-dim);
      padding: 16px 20px;
      border-radius: 24px;
      font-family: 'Inter', sans-serif;
      color: #e8e6e1;
      font-size: 15px;
      transition: 0.2s;
    }
    input:focus, textarea:focus, select:focus {
      outline: none;
      border-color: var(--gold);
      box-shadow: 0 0 0 2px rgba(199, 162, 59, 0.2);
    }
    textarea {
      resize: vertical;
      min-height: 120px;
    }
    .btn-submit {
      background: var(--gold);
      border: none;
      padding: 14px 32px;
      font-weight: 600;
      font-size: 16px;
      border-radius: 40px;
      color: #0a0908;
      cursor: pointer;
      transition: 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 12px;
      font-family: 'Inter', sans-serif;
    }
    .btn-submit:hover {
      background: var(--gold-light);
      transform: scale(0.98);
      box-shadow: 0 8px 20px rgba(199,162,59,0.2);
    }
    .form-note {
      font-size: 12px;
      color: #8e887c;
      margin-top: 20px;
      text-align: center;
    }

    /* Google Maps preview */
    .map-section {
      margin: 40px 0 80px;
      border-radius: 40px;
      overflow: hidden;
      border: 1px solid var(--border-dim);
      background: #0f0e0c;
    }
    .map-placeholder {
      background: #1f1c18;
      text-align: center;
      padding: 60px 20px;
      color: #b9b5aa;
    }
    .map-placeholder i {
      font-size: 56px;
      color: var(--gold);
      margin-bottom: 20px;
    }
    .btn-map {
      display: inline-block;
      margin-top: 20px;
      background: transparent;
      border: 1px solid var(--gold);
      padding: 12px 28px;
      border-radius: 40px;
      color: var(--gold);
      text-decoration: none;
      font-weight: 500;
      transition: 0.2s;
    }
    .btn-map:hover {
      background: var(--gold);
      color: #0a0908;
    }

    /* FAQ mini */
    .faq-section {
      background: var(--card-bg);
      border-radius: 48px;
      padding: 50px 48px;
      margin-bottom: 80px;
      border: 1px solid var(--border-dim);
    }
    .faq-section h3 {
      font-size: 32px;
      text-align: center;
      margin-bottom: 40px;
    }
    .faq-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 32px;
    }
    .faq-item {
      flex: 1;
      min-width: 240px;
    }
    .faq-item h4 {
      font-size: 20px;
      color: var(--gold);
      margin-bottom: 12px;
    }
    .faq-item p {
      color: #bcb7a8;
      line-height: 1.5;
      font-size: 14px;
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
      .contact-grid {
        flex-direction: column;
      }
      .faq-section {
        padding: 36px 24px;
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
        <li><a href="#">Tentang Kami</a></li>
        <li><a href="#" class="active">Kontak</a></li>
      </ul>
    </div>
  </div>
</header>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="#">Beranda</a> / Kontak Kami</div>
    <h1>Terhubung dengan <span>Kemewahan</span></h1>
    <div class="hero-sub">Kami hadir untuk konsultasi pribadi, layanan after-sales, dan pengalaman horologi eksklusif.</div>
  </div>
</section>

<main>
  <div class="container">
    <!-- KONTAK UTAMA + FORM -->
    <div class="contact-grid">
      <!-- Kolom info kontak -->
      <div class="contact-info">
        <h2>Butik Eksklusif</h2>
        <p style="margin-top: 12px; color: #bcb7a8;">Kunjungi gallery private kami atau hubungi tim kurator Rolex Istimewa.</p>
        <div class="info-detail">
          <div class="info-item">
            <i class="fas fa-map-marker-alt"></i>
            <div>
              <h4>Alamat Galleri</h4>
              <p>Jl. Senayan Kebanggaan No. 88, Pacific Place Lantai Mezzanine, Jakarta Selatan 12190</p>
            </div>
          </div>
          <div class="info-item">
            <i class="fas fa-phone-alt"></i>
            <div>
              <h4>Layanan 24/7 Kolektor</h4>
              <p><a href="tel:+6281234567890">+62 812 3456 7890</a> (WhatsApp & Telepon)</p>
            </div>
          </div>
          <div class="info-item">
            <i class="fas fa-envelope"></i>
            <div>
              <h4>Email Prioritas</h4>
              <p><a href="mailto:concierge@roleksistimewa.com">concierge@roleksistimewa.com</a></p>
            </div>
          </div>
          <div class="info-item">
            <i class="fas fa-clock"></i>
            <div>
              <h4>Jam Operasional</h4>
              <p>Senin - Minggu : 10.00 – 20.00 WIB<br>Khusus appointment di luar jam kerja tersedia untuk VIP.</p>
            </div>
          </div>
        </div>
        <div class="social-links">
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
          <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
      </div>

      <!-- Form kontak modern -->
      <div class="contact-form">
        <h3><i class="fas fa-pen-fancy" style="color: var(--gold); margin-right: 12px;"></i> Kirim pesan untuk Kurator</h3>
        <form id="contactForm" action="#" method="POST">
          <div class="form-group">
            <input type="text" id="nama" placeholder="Nama lengkap *" required>
          </div>
          <div class="form-group">
            <input type="email" id="email" placeholder="Alamat email *" required>
          </div>
          <div class="form-group">
            <input type="tel" id="telp" placeholder="Nomor WhatsApp / Telepon">
          </div>
          <div class="form-group">
            <select id="subject">
              <option value="">Pilih topik</option>
              <option>Konsultasi koleksi Rolex</option>
              <option>Penjualan / Trade-in</option>
              <option>Servis & perawatan</option>
              <option>Kerja sama & eksklusif</option>
              <option>Lainnya</option>
            </select>
          </div>
          <div class="form-group">
            <textarea id="message" placeholder="Ceritakan kebutuhan Anda, koleksi incaran, atau pertanyaan seputar keaslian jam..."></textarea>
          </div>
          <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Kirim Permintaan</button>
          <div class="form-note"><i class="fas fa-lock"></i> Data Anda aman, tim kami akan membalas dalam maksimal 1x24 jam.</div>
        </form>
        <div id="formFeedback" style="margin-top: 20px; font-size: 14px; color: var(--gold-light); text-align: center;"></div>
      </div>
    </div>

    <!-- MAPS / LOKASI PREMIUM -->
    <div class="map-section">
      <div class="map-placeholder">
        <i class="fas fa-map-marked-alt"></i>
        <h4 style="font-size: 24px; margin: 10px 0;">Kawasan Eksklusif Senayan</h4>
        <p>Rolex Istimewa Butik terletak di jantung distrik mewah Jakarta — akses valet parking & keamanan 24 jam.</p>
        <a href="#" class="btn-map" target="_blank"><i class="fas fa-directions"></i> Buka di Google Maps</a>
      </div>
      <!-- Untuk integrasi maps asli bisa disematkan, namun menggunakan placeholder -->
    </div>

    <!-- PERTANYAAN UMUM (FAQ) -->
    <div class="faq-section">
      <h3><i class="fas fa-circle-info" style="color: var(--gold); margin-right: 12px;"></i> Bantuan Cepat</h3>
      <div class="faq-grid">
        <div class="faq-item">
          <h4>Bagaimana verifikasi keaslian?</h4>
          <p>Setiap jam tangan dilengkapi sertifikat internasional, inspeksi oleh Rolex-specialist, dan garansi resmi kami.</p>
        </div>
        <div class="faq-item">
          <h4>Apakah menerima trade in?</h4>
          <p>Ya, kami menerima jam tangan mewah original untuk program tukar tambah dengan penilaian transparan.</p>
        </div>
        <div class="faq-item">
          <h4>Berapa lama pengiriman?</h4>
          <p>Pengiriman via kurir khusus berasuransi full, sampai ke kota besar dalam 1-2 hari kerja.</p>
        </div>
        <div class="faq-item">
          <h4>Apakah ada garansi purna jual?</h4>
          <p>Garansi 2 tahun untuk semua pembelian, plus layanan perawatan berkala di partner service center kami.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Testimoni kolektor singkat yang selaras -->
  <div style="background: #0c0b09; border-radius: 48px; margin: 0 40px 60px 40px; padding: 40px 30px; text-align: center;">
    <div class="container">
      <i class="fas fa-gem" style="font-size: 40px; color: var(--gold); opacity: 0.7;"></i>
      <p style="font-size: 19px; font-family: 'Cormorant Garamond', serif; max-width: 750px; margin: 20px auto;">"Layanan konsultasi dari tim Rolex Istimewa sangat personal dan profesional. Saya dibantu memilih Daytona yang langka dengan proses aman dan sertifikat lengkap. Rekomendasi tertinggi!"</p>
      <p style="font-weight: 600;">— Michelle Tan, kolektor & pengusaha</p>
    </div>
  </div>
</main>

<footer>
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

  // Active menu highlight untuk kontak
  const navLinks = document.querySelectorAll('.nav-links a');
  navLinks.forEach(link => {
    if(link.innerText.toLowerCase().includes("kontak")) {
      link.classList.add('active');
    } else if(link.innerText.toLowerCase().includes("tentang")){
      link.classList.remove('active');
    }
  });

  // Form submission dengan notifikasi elegan (simulasi)
  const form = document.getElementById('contactForm');
  const feedback = document.getElementById('formFeedback');

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const nama = document.getElementById('nama').value.trim();
    const email = document.getElementById('email').value.trim();
    if(!nama || !email) {
      feedback.innerHTML = '<i class="fas fa-exclamation-circle"></i> Harap isi nama lengkap dan email terlebih dahulu.';
      feedback.style.color = "#e2c174";
      setTimeout(() => { feedback.innerHTML = ''; }, 3000);
      return;
    }
    // Simulasi pengiriman
    feedback.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Mengirim permintaan Anda...';
    setTimeout(() => {
      feedback.innerHTML = '<i class="fas fa-check-circle"></i> Terima kasih! Kurator kami akan segera menghubungi Anda dalam 1x24 jam.';
      feedback.style.color = "#c7a23b";
      form.reset();
      setTimeout(() => {
        feedback.innerHTML = '';
      }, 5000);
    }, 800);
  });

  // Interactive map button alert (just a nice touch)
  const mapBtn = document.querySelector('.btn-map');
  if(mapBtn) {
    mapBtn.addEventListener('click', function(e) {
      e.preventDefault();
      alert("📍 Rolex Istimewa Butik: Jl. Senayan Kebanggaan No. 88, Pacific Place Lantai Mezzanine, Jakarta Selatan. Kami tunggu kunjungan Anda (disarankan appointment).");
    });
  }

  // WhatsApp / telepon link pada tombol sosial media (simulasi)
  const waLink = document.querySelector('.social-links a[aria-label="WhatsApp"]');
  if(waLink) {
    waLink.addEventListener('click', (e) => {
      e.preventDefault();
      window.open('https://wa.me/6281234567890?text=Halo%20Rolex%20Istimewa,%20saya%20tertarik%20dengan%20koleksi%20Rolex%20asli', '_blank');
    });
  }
  // instagram fake demo
  const igLink = document.querySelector('.social-links a[aria-label="Instagram"]');
  if(igLink) {
    igLink.addEventListener('click', (e) => {
      e.preventDefault();
      alert("✨ Ikuti instagram resmi @roleksistimewa untuk koleksi terbaru dan event eksklusif.");
    });
  }
</script>
</body>
</html>