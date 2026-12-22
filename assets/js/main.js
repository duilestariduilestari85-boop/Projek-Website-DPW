console.log("JavaScript berhasil terhubung!");

// Function reusable
function toggleElement(element, className) {
    if (element) {
        element.classList.toggle(className);
    }
}

// 1. Modal Konfirmasi Hapus Produk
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
        alert("Konfirmasi penghapusan berhasil!");

        hapusModal.classList.add("hidden");
        hapusModal.classList.remove("flex");
    });
}

// 2. Accordion FAQ Eksklusif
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

// 3. Live Search dan Jumlah Hasil Produk
const searchInput = document.getElementById("productSearch");
const productCards = document.querySelectorAll(".product-card");
const noProductMessage = document.getElementById("noProduct");
const jumlahHasil = document.getElementById("jumlah-hasil");

function updateJumlahHasil(jumlahTampil) {
    if (jumlahHasil) {
        jumlahHasil.textContent =
            `Menampilkan ${jumlahTampil} dari ${productCards.length} produk`;
    }
}

if (searchInput) {
    searchInput.addEventListener("input", function() {
        const keyword = searchInput.value.toLowerCase();
        let jumlahProduk = 0;

        productCards.forEach(function(card) {
            const namaProduk = card.textContent.toLowerCase();
            const cocok = namaProduk.includes(keyword);

            card.style.display = cocok ? "" : "none";

            if (cocok) {
                jumlahProduk++;
            }
        });

        updateJumlahHasil(jumlahProduk);

        if (noProductMessage) {
            noProductMessage.style.display =
                jumlahProduk === 0 ? "block" : "none";
        }
    });
}

updateJumlahHasil(productCards.length);

// 4. Dark Mode
const themeToggle = document.getElementById("themeToggle");

if (themeToggle) {
    const temaTersimpan = localStorage.getItem("theme");

    if (temaTersimpan === "dark") {
        document.body.classList.add("dark-mode");
        themeToggle.textContent = "☀️";
    }

    themeToggle.addEventListener("click", function() {
        document.body.classList.toggle("dark-mode");

        const modeGelap = document.body.classList.contains("dark-mode");

        themeToggle.textContent = modeGelap ? "☀️" : "🌙";

        localStorage.setItem("theme", modeGelap ? "dark" : "light");
    });
}

// 5. Mobile Menu
const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", function() {
        toggleElement(navLinks, "active");

        const menuOpen = navLinks.classList.contains("active");

        menuToggle.textContent = menuOpen ? "✕" : "☰";
        menuToggle.setAttribute(
            "aria-label",
            menuOpen ? "Tutup menu" : "Buka menu"
        );
    });
}

// 6. Tabs Detail Produk
const tabButtons = document.querySelectorAll(".tab-button");
const tabProducts = document.querySelectorAll("[data-category]");

tabButtons.forEach(function(button) {
    button.addEventListener("click", function() {
        const kategori = button.getAttribute("data-tab");

        tabButtons.forEach(function(tab) {
            tab.classList.remove("active");
        });

        button.classList.add("active");

        tabProducts.forEach(function(product) {
            const kategoriProduk = product.getAttribute("data-category");

            if (kategori === "semua" || kategoriProduk === kategori) {
                product.style.display = "";
            } else {
                product.style.display = "none";
            }
        });
    });
});