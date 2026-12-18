console.log("JavaScript berhasil terhubung!");

// 1. Konfirmasi Hapus Produk
document.querySelectorAll(".btn-hapus").forEach(function(tombol) {
    tombol.addEventListener("click", function(event) {
        event.preventDefault();

        const yakin = confirm("Apakah Anda yakin ingin menghapus produk ini?");

        if (yakin) {
            alert("Konfirmasi penghapusan berhasil!");
        }
    });
});

// 2. Accordion FAQ
document.querySelectorAll(".accordion-toggle").forEach(function(toggle) {
    toggle.addEventListener("click", function() {
        const jawaban = toggle.nextElementSibling;
        const terbuka = jawaban.style.display === "block";

        jawaban.style.display = terbuka ? "none" : "block";

        const icon = toggle.querySelector("span");
        if (icon) {
            icon.textContent = terbuka ? "+" : "−";
        }
    });
});