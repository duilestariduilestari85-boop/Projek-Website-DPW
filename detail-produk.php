<?php
$pageTitle = "Detail Produk | Tebu Segar";
$activePage = "";
require_once 'includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Beranda</a> /
      <a href="katalog.php">Katalog</a> /
      <span aria-current="page">Detail Produk</span>
    </div>
    <span class="eyebrow">INFORMASI PRODUK</span>
    <h1>Detail Produk</h1>
    <p>Kenali pilihan minuman Tebu Segar lebih dekat.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="product-tabs">
      <button class="tab-button active" data-tab="semua">Semua</button>
      <button class="tab-button" data-tab="kecil">Kecil</button>
      <button class="tab-button" data-tab="sedang">Sedang</button>
      <button class="tab-button" data-tab="besar">Besar</button>
    </div>
  </div>

  <div class="container detail-list">

    <article class="detail-card" id="kecil-dingin" data-category="kecil">
      <img src="images/es_tebu_kecil_dingin.jpeg" alt="Es tebu kecil dingin">
      <div class="detail-content">
        <span class="product-tag">Praktis</span>
        <h2>Es Tebu Kecil Dingin</h2>
        <p>Pilihan minuman sari tebu ukuran kecil yang disajikan dingin untuk menemani aktivitas sehari-hari.</p>
        <dl class="product-specs">
          <div><dt>Kategori</dt><dd>Minuman sari tebu</dd></div>
          <div><dt>Ukuran</dt><dd>Kecil</dd></div>
          <div><dt>Sajian</dt><dd>Dingin</dd></div>
          <div><dt>Bahan utama</dt><dd>Sari tebu</dd></div>
        </dl>
        <strong class="detail-price">Rp2.000</strong>
        <a href="katalog.php" class="btn btn-primary">Kembali ke Katalog</a>
      </div>
    </article>

    <article class="detail-card" id="kecil-biasa" data-category="kecil">
      <img src="images/es_tebu_kecil_biasa.jpeg" alt="Es tebu kecil biasa">
      <div class="detail-content">
        <span class="product-tag">Pilihan Hemat</span>
        <h2>Es Tebu Kecil Biasa</h2>
        <p>Minuman sari tebu ukuran kecil untuk pilihan yang sederhana dan praktis.</p>
        <dl class="product-specs">
          <div><dt>Kategori</dt><dd>Minuman sari tebu</dd></div>
          <div><dt>Ukuran</dt><dd>Kecil</dd></div>
          <div><dt>Sajian</dt><dd>Biasa</dd></div>
          <div><dt>Bahan utama</dt><dd>Sari tebu</dd></div>
        </dl>
        <strong class="detail-price">Rp2.000</strong>
        <a href="katalog.php" class="btn btn-primary">Kembali ke Katalog</a>
      </div>
    </article>

    <article class="detail-card" id="sedang-dingin" data-category="sedang">
      <img src="images/es_tebu_sedang_dingin.jpeg" alt="Es tebu sedang dingin">
      <div class="detail-content">
        <span class="product-tag">Favorit</span>
        <h2>Es Tebu Sedang Dingin</h2>
        <p>Ukuran sedang dengan sajian dingin yang cocok dinikmati saat cuaca panas.</p>
        <dl class="product-specs">
          <div><dt>Kategori</dt><dd>Minuman sari tebu</dd></div>
          <div><dt>Ukuran</dt><dd>Sedang</dd></div>
          <div><dt>Sajian</dt><dd>Dingin</dd></div>
          <div><dt>Bahan utama</dt><dd>Sari tebu</dd></div>
        </dl>
        <strong class="detail-price">Rp5.000</strong>
        <a href="katalog.php" class="btn btn-primary">Kembali ke Katalog</a>
      </div>
    </article>

    <article class="detail-card" id="sedang-biasa" data-category="sedang">
      <img src="images/es_tebu_sedang_biasa.jpeg" alt="Es tebu sedang biasa">
      <div class="detail-content">
        <span class="product-tag">Tersedia</span>
        <h2>Es Tebu Sedang Biasa</h2>
        <p>Pilihan ukuran sedang bagi yang ingin menikmati sari tebu dengan porsi lebih banyak.</p>
        <dl class="product-specs">
          <div><dt>Kategori</dt><dd>Minuman sari tebu</dd></div>
          <div><dt>Ukuran</dt><dd>Sedang</dd></div>
          <div><dt>Sajian</dt><dd>Biasa</dd></div>
          <div><dt>Bahan utama</dt><dd>Sari tebu</dd></div>
        </dl>
        <strong class="detail-price">Rp5.000</strong>
        <a href="katalog.php" class="btn btn-primary">Kembali ke Katalog</a>
      </div>
    </article>

    <article class="detail-card" id="besar-biasa" data-category="besar">
      <img src="images/es_tebu_besar_biasa.jpeg" alt="Es tebu besar biasa">
      <div class="detail-content">
        <span class="product-tag">Ukuran Besar</span>
        <h2>Es Tebu Besar Biasa</h2>
        <p>Pilihan ukuran besar untuk menikmati sari tebu dengan porsi yang lebih banyak.</p>
        <dl class="product-specs">
          <div><dt>Kategori</dt><dd>Minuman sari tebu</dd></div>
          <div><dt>Ukuran</dt><dd>Besar</dd></div>
          <div><dt>Sajian</dt><dd>Biasa</dd></div>
          <div><dt>Bahan utama</dt><dd>Sari tebu</dd></div>
        </dl>
        <strong class="detail-price">Rp10.000</strong>
        <a href="katalog.php" class="btn btn-primary">Kembali ke Katalog</a>
      </div>
    </article>

  </div>
</section>

<?php
require_once 'includes/footer.php';
?>