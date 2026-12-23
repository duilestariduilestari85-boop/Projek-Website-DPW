<?php
$pageTitle = "Beranda | Tebu Segar";
$activePage = "beranda";

include 'includes/header.php';
?>

  <section class="hero">
    <div class="container hero-content">
      <div class="hero-text">
        <span class="eyebrow">SEGAR ALAMI SETIAP HARI</span>
        <h1>Kesegaran Alami dalam Setiap Tegukan.</h1>
        <p>
          Nikmati kesegaran minuman sari tebu yang dibuat dari tebu pilihan.
          Sederhana, menyegarkan, dan cocok menemani aktivitas harianmu.
        </p>
        <div class="hero-actions">
          <a href="katalog.php" class="btn btn-primary">Lihat Katalog</a>
          <a href="tentang.php" class="btn btn-outline">Kenali Kami</a>
        </div>
      </div>

      <div class="hero-image">
        <img src="images/es_tebu_sedang_dingin.jpeg" alt="Es tebu segar">
        <div class="image-caption">
          <strong>Fresh & Natural</strong>
          <span>Kesegaran dari sari tebu pilihan</span>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-heading">
        <span class="eyebrow">KENAPA TEBU SEGAR?</span>
        <h2>Kesegaran yang Sederhana</h2>
        <p>Menikmati minuman segar tidak harus rumit.</p>
      </div>

      <div class="feature-grid">
        <article class="feature-card">
          <div class="feature-icon">✦</div>
          <h3>Bahan Pilihan</h3>
          <p>Menggunakan tebu pilihan untuk menghasilkan sari tebu yang segar.</p>
        </article>

        <article class="feature-card">
          <div class="feature-icon">❋</div>
          <h3>Disajikan Segar</h3>
          <p>Minuman disiapkan agar dapat dinikmati dalam keadaan menyegarkan.</p>
        </article>

        <article class="feature-card">
          <div class="feature-icon">♡</div>
          <h3>Harga Terjangkau</h3>
          <p>Pilihan ukuran dan harga yang ramah untuk berbagai kalangan.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="section section-soft">
    <div class="container">
      <div class="section-heading">
        <span class="eyebrow">PILIHAN FAVORIT</span>
        <h2>Temukan Kesukaanmu</h2>
        <p>Berbagai pilihan ukuran minuman sari tebu tersedia untukmu.</p>
      </div>

      <div class="product-grid home-products">
        <article class="product-card">
          <img src="images/es_tebu_kecil_dingin.jpeg" alt="Es tebu kecil dingin">
          <div class="product-info">
            <span class="product-tag">Praktis</span>
            <h3>Es Tebu Kecil Dingin</h3>
            <p class="product-price">Rp2.000</p>
          </div>
        </article>

        <article class="product-card">
          <img src="images/es_tebu_sedang_dingin.jpeg" alt="Es tebu sedang dingin">
          <div class="product-info">
            <span class="product-tag">Favorit</span>
            <h3>Es Tebu Sedang Dingin</h3>
            <p class="product-price">Rp5.000</p>
          </div>
        </article>

        <article class="product-card">
          <img src="images/es_tebu_besar_biasa.jpeg" alt="Es tebu besar biasa">
          <div class="product-info">
            <span class="product-tag">Ukuran Besar</span>
            <h3>Es Tebu Besar Biasa</h3>
            <p class="product-price">Rp10.000</p>
          </div>
        </article>
      </div>

      <div class="center-action">
        <a href="katalog.php" class="btn btn-primary">Lihat Semua Produk</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container story-preview">
      <div>
        <span class="eyebrow">TENTANG KAMI</span>
        <h2>Kesegaran yang Berawal dari Alam</h2>
        <p>
          Tebu Segar hadir sebagai pilihan minuman sederhana dengan
          mengutamakan kesegaran sari tebu dan harga yang terjangkau.
        </p>
        <a href="tentang.php" class="text-link">Selengkapnya tentang kami →</a>
      </div>
      <div class="story-box">
        <span class="story-mark">TS</span>
        <h3>Tebu Segar</h3>
        <p>Segar alami, nikmat setiap hari.</p>
      </div>
    </div>
  </section>

  <section class="section faq-section">
    <div class="container">
      <div class="section-heading">
        <span class="eyebrow">PUNYA PERTANYAAN?</span>
        <h2>Pertanyaan yang Sering Diajukan</h2>
        <p>Temukan jawaban dari beberapa pertanyaan tentang Tebu Segar.</p>
      </div>

      <div class="faq-list">
        <details class="faq-item">
          <summary>Apa itu Tebu Segar?</summary>
          <p>Tebu Segar merupakan website yang menyediakan informasi dan pilihan minuman sari tebu segar.</p>
        </details>

        <details class="faq-item">
          <summary>Apa saja ukuran minuman yang tersedia?</summary>
          <p>Tersedia beberapa pilihan ukuran minuman, mulai dari kecil, sedang, hingga besar.</p>
        </details>

        <details class="faq-item">
          <summary>Bagaimana cara melihat daftar produk dan harga?</summary>
          <p>Pengunjung dapat membuka halaman Katalog untuk melihat daftar produk beserta harganya.</p>
        </details>
      </div>
    </div>
  </section>

  <section class="cta-section">
    <div class="container cta-content">
      <h2>Sudah Siap Menikmati Kesegaran?</h2>
      <p>Temukan pilihan minuman Tebu Segar yang sesuai dengan seleramu.</p>
      <a href="katalog.php" class="btn btn-light">Jelajahi Katalog</a>
    </div>
  </section>

<?php include 'includes/footer.php'; ?>