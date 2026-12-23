<?php
$pageTitle = "Kontak | Tebu Segar";
$activePage = "kontak";
require_once 'includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow">HUBUNGI KAMI</span>
    <h1>Kontak Tebu Segar</h1>
    <p>Punya pertanyaan atau ingin mengetahui informasi lebih lanjut?</p>
  </div>
</section>

<section class="section">
  <div class="container contact-layout">
    <div class="contact-info">
      <span class="eyebrow">INFORMASI</span>
      <h2>Kami Siap Membantu</h2>
      <p>Silakan gunakan informasi berikut untuk mengenal dan menghubungi Tebu Segar.</p>

      <div class="contact-item">
        <span class="contact-icon">⌖</span>
        <div>
          <h3>Alamat</h3>
          <p>Alamat usaha belum dicantumkan.</p>
        </div>
      </div>

      <div class="contact-item">
        <span class="contact-icon">☎</span>
        <div>
          <h3>Telepon</h3>
          <p>Nomor kontak belum dicantumkan.</p>
        </div>
      </div>

      <div class="contact-item">
        <span class="contact-icon">✉</span>
        <div>
          <h3>Email</h3>
          <p>Email belum dicantumkan.</p>
        </div>
      </div>

      <div class="contact-item">
        <span class="contact-icon">◷</span>
        <div>
          <h3>Jam Operasional</h3>
          <p>Setiap hari, 09.30–16.30.</p>
        </div>
      </div>

      <div class="map-placeholder">
        <span>⌖</span>
        <strong>Lokasi Tebu Segar</strong>
        <p>Informasi lokasi akan ditampilkan di sini.</p>
      </div>
    </div>

    <div class="contact-form-card">
      <h2>Kirim Pesan</h2>
      <p>Isi formulir berikut untuk menyampaikan pertanyaan atau pesan.</p>

      <form id="contactForm">
        <div class="form-group">
          <label for="nama">Nama Lengkap</label>
          <input type="text" id="nama" name="nama" placeholder="Masukkan nama" required>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="nama@email.com" required>
        </div>

        <div class="form-group">
          <label for="subjek">Subjek</label>
          <input type="text" id="subjek" name="subjek" placeholder="Subjek pesan" required>
        </div>

        <div class="form-group">
          <label for="pesan">Pesan</label>
          <textarea id="pesan" name="pesan" rows="5" placeholder="Tuliskan pesanmu..." required minlength="10"></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-full">Kirim Pesan</button>
        <p id="formMessage" class="form-message" aria-live="polite"></p>
      </form>
    </div>
  </div>
</section>

<script>
  const contactForm = document.getElementById("contactForm");
  const formMessage = document.getElementById("formMessage");

  contactForm.addEventListener("submit", function(event) {
    event.preventDefault();

    if (!contactForm.checkValidity()) {
      contactForm.reportValidity();
      return;
    }

    formMessage.textContent =
      "Formulir berhasil divalidasi. Fitur pengiriman pesan belum terhubung ke server.";
    formMessage.classList.add("success-message");
    contactForm.reset();
  });
</script>

<?php
require_once 'includes/footer.php';
?>