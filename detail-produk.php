<?php
$pageTitle = "Detail Produk | Tebu Segar";
$activePage = "";

require_once 'includes/koneksi.php';
require_once 'includes/functions.php';

$produk = null;

// Validasi ID produk dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id !== false && $id !== null && $id > 0) {
    // Ambil produk berdasarkan ID menggunakan PDO prepared statement
    $query = "SELECT * FROM produk WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['id' => $id]);

    $produk = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Label produk
$labelProduk = [
    1 => "Praktis",
    2 => "Pilihan Hemat",
    3 => "Favorit",
    4 => "Tersedia",
    5 => "Ukuran Besar"
];

// Menentukan sajian
$sajian = "Biasa";

if ($produk && stripos($produk['nama'], 'Dingin') !== false) {
    $sajian = "Dingin";
}

include 'includes/header.php';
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
  <div class="container detail-list">

    <?php if ($produk): ?>

      <article
        class="detail-card"
        id="produk-<?= (int) $produk['id'] ?>"
        data-category="<?= htmlspecialchars($produk['kategori'], ENT_QUOTES, 'UTF-8') ?>"
      >
        <img
          src="<?= htmlspecialchars($produk['gambar'], ENT_QUOTES, 'UTF-8') ?>"
          alt="<?= htmlspecialchars($produk['nama'], ENT_QUOTES, 'UTF-8') ?>"
        >

        <div class="detail-content">
          <span class="product-tag">
            <?= htmlspecialchars($labelProduk[$produk['id']] ?? "Tersedia") ?>
          </span>

          <h2><?= htmlspecialchars($produk['nama'], ENT_QUOTES, 'UTF-8') ?></h2>

          <p>
            <?= htmlspecialchars($produk['deskripsi'], ENT_QUOTES, 'UTF-8') ?>
          </p>

          <dl class="product-specs">
            <div>
              <dt>Kategori</dt>
              <dd>Minuman sari tebu</dd>
            </div>

            <div>
              <dt>Ukuran</dt>
              <dd><?= htmlspecialchars(ucfirst($produk['kategori']), ENT_QUOTES, 'UTF-8') ?></dd>
            </div>

            <div>
              <dt>Sajian</dt>
              <dd><?= htmlspecialchars($sajian, ENT_QUOTES, 'UTF-8') ?></dd>
            </div>

            <div>
              <dt>Bahan utama</dt>
              <dd>Sari tebu</dd>
            </div>
          </dl>

          <strong class="detail-price">
            <?= htmlspecialchars(formatRupiah($produk['harga'])) ?>
          </strong>

          <a href="katalog.php" class="btn btn-primary">
            Kembali ke Katalog
          </a>
        </div>
      </article>

    <?php else: ?>

      <div class="no-product">
        <h2>Produk Tidak Ditemukan</h2>
        <p>Maaf, produk yang kamu cari tidak tersedia.</p>
        <a href="katalog.php" class="btn btn-primary">
          Kembali ke Katalog
        </a>
      </div>

    <?php endif; ?>

  </div>
</section>

<?php include 'includes/footer.php'; ?>