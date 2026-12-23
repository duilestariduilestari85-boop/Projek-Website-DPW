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

// 3. Data dan Render Produk Dinamis
let dataProduk = [];

const katalogContainer = document.getElementById("katalog-container");
const jumlahHasil = document.getElementById("jumlah-hasil");
const noProduct = document.getElementById("noProduct");

const linkDetailProduk = {
    1: "detail-produk.html#kecil-dingin",
    2: "detail-produk.html#kecil-biasa",
    3: "detail-produk.html#sedang-dingin",
    4: "detail-produk.html#sedang-biasa",
    5: "detail-produk.html#besar-biasa"
};

const labelProduk = {
    1: "Praktis",
    2: "Pilihan Hemat",
    3: "Favorit",
    4: "Tersedia",
    5: "Ukuran Besar"
};

function renderProduk(daftarProduk) {
    if (!katalogContainer) return;

    katalogContainer.innerHTML = "";

    daftarProduk.forEach(function(produk) {
        const kartu = `
            <article class="product-card" data-category="${produk.kategori}">
                <img src="${produk.gambar}" alt="${produk.nama}">
                <div class="product-info">
                    <span class="product-tag">${labelProduk[produk.id] || "Tersedia"}</span>
                    <h3>${produk.nama}</h3>
                    <p>${produk.deskripsi}</p>
                    <div class="product-bottom">
                        <strong class="product-price">
                            Rp${produk.harga.toLocaleString("id-ID")}
                        </strong>
                        <a href="${linkDetailProduk[produk.id] || "detail-produk.html"}"
                           class="btn btn-small">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </article>
        `;

        katalogContainer.innerHTML += kartu;
    });

    if (jumlahHasil) {
        jumlahHasil.textContent =
            `Menampilkan ${daftarProduk.length} dari ${dataProduk.length} produk`;
    }

    if (noProduct) {
        noProduct.hidden = daftarProduk.length !== 0;
    }
}

// 4. Fetch API dan Memuat JSON
async function muatDataProduk() {
    if (!katalogContainer) return;

    try {
        const response = await fetch("assets/data/produk.json");

        if (!response.ok) {
            throw new Error("Gagal mengambil data produk.");
        }

        dataProduk = await response.json();

        renderProduk(dataProduk);

    } catch (error) {
        console.error("Terjadi kesalahan:", error);

        katalogContainer.innerHTML = "";
        if (jumlahHasil) {
            jumlahHasil.textContent = "Gagal memuat produk.";
        }
    }
}

muatDataProduk();

// 5. Live Search Produk
const searchInput = document.getElementById("search-produk");

if (searchInput) {
    searchInput.addEventListener("input", function() {
        const keyword = searchInput.value.toLowerCase();

        document.querySelectorAll(".filter-btn").forEach(function(button) {
            button.classList.toggle(
                "active",
                button.dataset.kategori === "semua"
            );
        });

        const hasilSearch = dataProduk.filter(function(produk) {
            return produk.nama.toLowerCase().includes(keyword) ||
                   produk.kategori.toLowerCase().includes(keyword);
        });

        renderProduk(hasilSearch);
    });
}

// 6. Filter Kategori
const filterButtons = document.querySelectorAll(".filter-btn");

filterButtons.forEach(function(button) {
    button.addEventListener("click", function() {
        const kategori = button.dataset.kategori;

        filterButtons.forEach(function(btn) {
            btn.classList.remove("active");
        });

        button.classList.add("active");

        if (searchInput) {
            searchInput.value = "";
        }

        const hasilFilter = kategori === "semua"
            ? dataProduk
            : dataProduk.filter(function(produk) {
                return produk.kategori === kategori;
            });

        renderProduk(hasilFilter);
    });
});

// 7. Sort Harga
const sortHarga = document.getElementById("sort-harga");

if (sortHarga) {
    sortHarga.addEventListener("change", function() {
        const keyword = searchInput ? searchInput.value.toLowerCase() : "";

        const tombolAktif = document.querySelector(".filter-btn.active");
        const kategori = tombolAktif
            ? tombolAktif.dataset.kategori
            : "semua";

        let hasil = dataProduk.filter(function(produk) {
            const cocokNama =
                produk.nama.toLowerCase().includes(keyword) ||
                produk.kategori.toLowerCase().includes(keyword);

            const cocokKategori =
                kategori === "semua" || produk.kategori === kategori;

            return cocokNama && cocokKategori;
        });

        if (sortHarga.value === "termurah") {
            hasil = [...hasil].sort(function(a, b) {
                return a.harga - b.harga;
            });
        } else if (sortHarga.value === "termahal") {
            hasil = [...hasil].sort(function(a, b) {
                return b.harga - a.harga;
            });
        }

        renderProduk(hasil);
    });
}

// 8. Dark Mode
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

// 9. Mobile Menu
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

// 10. Tabs Detail Produk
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