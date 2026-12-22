console.log("JavaScript berhasil terhubung!");

// Fungsi untuk membuka dan menutup elemen
function toggleElement(element, className) {
    if (element) {
        element.classList.toggle(className);
    }
}

// Modal Konfirmasi Hapus
const hapusModal = document.getElementById("hapusModal");
const batalHapus = document.getElementById("batalHapus");
const konfirmasiHapus = document.getElementById("konfirmasiHapus");

document.querySelectorAll(".btn-hapus").forEach(function(tombol) {
    tombol.addEventListener("click", function(event) {
        event.preventDefault();

        if (hapusModal) {
            hapusModal.classList.remove("hidden");
            hapusModal.classList.add("flex");
        }
    });
});

if (batalHapus && hapusModal) {
    batalHapus.addEventListener("click", function() {
        hapusModal.classList.add("hidden");
        hapusModal.classList.remove("flex");
    });
}

if (konfirmasiHapus && hapusModal) {
    konfirmasiHapus.addEventListener("click", function() {
        hapusModal.classList.add("hidden");
        hapusModal.classList.remove("flex");
        alert("Konfirmasi penghapusan berhasil!");
    });
}

// Accordion FAQ Eksklusif
const faqItems = document.querySelectorAll(".faq-item");

faqItems.forEach(function(item) {
    item.addEventListener("toggle", function() {
        if (item.open) {
            faqItems.forEach(function(otherItem) {
                if (otherItem !== item) {
                    otherItem.open = false;
                }
            });
        }
    });
});

// Live Search Produk
const catalogSearchInput = document.getElementById("productSearch");

if (catalogSearchInput) {
    const catalogProductCards = document.querySelectorAll(".product-card");
    const noProductMessage = document.getElementById("noProduct");

    catalogSearchInput.addEventListener("input", function() {
        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        catalogProductCards.forEach(function(card) {
            const productName = card.querySelector("h3").textContent.toLowerCase();

            const cocok = productName.includes(keyword);
            card.style.display = cocok ? "" : "none";

            if (cocok) visibleCount++;
        });

        if (noProductMessage) {
            noProductMessage.hidden = visibleCount !== 0;
        }
    });
}

// Dark Mode
const themeToggle = document.getElementById("themeToggle");

if (themeToggle) {
    const savedTheme = localStorage.getItem("theme");

    if (savedTheme === "dark") {
        document.body.classList.add("dark-mode");
        themeToggle.textContent = "☀️";
    }

    themeToggle.addEventListener("click", function() {
        document.body.classList.toggle("dark-mode");

        const isDark = document.body.classList.contains("dark-mode");

        themeToggle.textContent = isDark ? "☀️" : "🌙";
        localStorage.setItem("theme", isDark ? "dark" : "light");
    });
}

// Mobile Menu
const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", function() {
        toggleElement(navLinks, "active");

        const menuOpen = navLinks.classList.contains("active");

        menuToggle.textContent = menuOpen ? "✕" : "☰";
        menuToggle.setAttribute("aria-label", menuOpen ? "Tutup menu" : "Buka menu");
    });
}

// Tabs Detail Produk
const tabButtons = document.querySelectorAll(".tab-button");
const detailCards = document.querySelectorAll(".detail-card");

tabButtons.forEach(function(button) {
    button.addEventListener("click", function() {
        const kategori = button.dataset.tab;

        tabButtons.forEach(function(tab) {
            tab.classList.remove("active");
        });

        button.classList.add("active");

        detailCards.forEach(function(card) {
            const cocok = kategori === "semua" || card.dataset.category === kategori;
            card.style.display = cocok ? "" : "none";
        });
    });
});