<?php
$pageTitle = "Katalog | Tebu Segar";
$activePage = "katalog";

require_once 'includes/header.php';
require_once 'includes/data-produk.php';
require_once 'includes/functions.php';
?>

  <section class="page-banner">
    <div class="container">
      <span class="eyebrow">PILIHAN PRODUK</span>
      <h1>Katalog Produk</h1>
      <p>Temukan pilihan minuman sari tebu sesuai ukuran dan seleramu.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">

      <!-- Live Search Produk -->
      <div class="catalog-search">
        <input
          type="search"
          id="search-produk"
          placeholder="Cari produk..."
          aria-label="Cari produk"
        >
      </div>

      <!-- Jumlah Hasil -->
      <p id="jumlah-hasil" class="result-count">
        Menampilkan <?= count($dataProduk) ?> produk
      </p>

      <!-- Filter Kategori -->
      <div class="filter-kategori">
        <button type="button" class="filter-btn active" data-kategori="semua">
          Semua
        </button>
        <button type="button" class="filter-btn" data-kategori="kecil">
          Kecil
        </button>
        <button type="button" class="filter-btn" data-kategori="sedang">
          Sedang
        </button>
        <button type="button" class="filter-btn" data-kategori="besar">
          Besar
        </button>
      </div>

      <!-- Sort Harga -->
      <div class="sort-produk">
        <label for="sort-harga">Urutkan harga:</label>
        <select id="sort-harga">
          <option value="default">Default</option>
          <option value="termurah">Termurah</option>
          <option value="termahal">Termahal</option>
        </select>
      </div>

      <!-- Daftar Produk dari PHP -->
      <div class="product-grid" id="katalog-container">

        <?php
        $labelProduk = [
            1 => "Praktis",
            2 => "Pilihan Hemat",
            3 => "Favorit",
            4 => "Tersedia",
            5 => "Ukuran Besar"
        ];

        $linkDetailProduk = [
            1 => "detail-produk.php#kecil-dingin",
            2 => "detail-produk.php#kecil-biasa",
            3 => "detail-produk.php#sedang-dingin",
            4 => "detail-produk.php#sedang-biasa",
            5 => "detail-produk.php#besar-biasa"
        ];
        ?>

        <?php foreach ($dataProduk as $produk): ?>
          <article class="product-card" data-category="<?= htmlspecialchars($produk['kategori']) ?>">

            <img
              src="<?= htmlspecialchars($produk['gambar']) ?>"
              alt="<?= htmlspecialchars($produk['nama']) ?>"
            >

            <div class="product-info">
              <span class="product-tag">
                <?= htmlspecialchars($labelProduk[$produk['id']] ?? "Tersedia") ?>
              </span>

              <h3><?= htmlspecialchars($produk['nama']) ?></h3>

              <p><?= htmlspecialchars(singkatDeskripsi($produk['deskripsi'], 60)) ?></p>

              <div class="product-bottom">
                <strong class="product-price">
                  <?= htmlspecialchars(formatRupiah($produk['harga'])) ?>
                </strong>

                <a
                  href="<?= htmlspecialchars($linkDetailProduk[$produk['id']] ?? 'detail-produk.php') ?>"
                  class="btn btn-small"
                >
                  Lihat Detail
                </a>
              </div>
            </div>

          </article>
        <?php endforeach; ?>

      </div>

      <!-- Pesan Jika Produk Tidak Ditemukan -->
      <p id="noProduct" class="no-product" hidden>
        Produk tidak ditemukan.
      </p>

    </div>
  </section>

  <section class="section section-soft">
    <div class="container">
      <div class="section-heading">
        <span class="eyebrow">DAFTAR HARGA</span>
        <h2>Harga Produk</h2>
        <p>Informasi harga berdasarkan pilihan produk.</p>
      </div>

      <div class="table-wrapper">
        <table class="price-table">
          <thead>
            <tr>
              <th>Nama Produk</th>
              <th>Ukuran</th>
              <th>Harga</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($dataProduk as $produk): ?>
              <tr>
                <td><?= htmlspecialchars($produk['nama']) ?></td>
                <td><?= htmlspecialchars(ucfirst($produk['kategori'])) ?></td>
                <td><?= htmlspecialchars(formatRupiah($produk['harga'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="hours-card">
        <div>
          <span class="eyebrow">JAM OPERASIONAL</span>
          <h3>Kunjungi Tebu Segar</h3>
          <p>Kami siap melayani setiap hari.</p>
        </div>
        <strong>09.30 – 16.30</strong>
      </div>
    </div>
  </section>

  <section class="cta-section">
    <div class="container cta-content">
      <h2>Ada yang Ingin Ditanyakan?</h2>
      <p>Hubungi kami untuk informasi lebih lanjut mengenai produk.</p>
      <a href="kontak.php" class="btn btn-light">Hubungi Kami</a>
    </div>
  </section>

<script>
  window.dataProduk = <?= json_encode(
      $dataProduk,
      JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
  ) ?>;
</script>

<?php require_once 'includes/footer.php'; ?>