<?php
require_once 'includes/proteksi.php';

$pageTitle = "Dashboard Admin | Tebu Segar";
$activePage = "dashboard";

require_once 'includes/header.php';
?>

<header class="mb-8">
    <p class="text-sm text-green-700 font-semibold">ADMIN PANEL</p>
    <h2 class="text-3xl font-bold text-gray-800 mt-2">Dashboard</h2>
    <p class="text-gray-500 mt-2">Selamat datang di halaman pengelolaan Tebu Segar.</p>

    <button type="button" id="themeToggle"
        class="mt-5 bg-gray-800 hover:bg-gray-700 text-white px-5 py-3 rounded-xl text-sm font-semibold transition">
        🌙 Aktifkan Dark Mode
    </button>
</header>

<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-center">
            <p class="text-gray-500 font-medium">Total Produk</p>
            <span class="bg-green-100 text-green-700 p-3 rounded-xl">📦</span>
        </div>
        <h3 class="text-3xl font-bold text-gray-800 mt-5">3</h3>
        <p class="text-sm text-gray-400 mt-2">Varian produk tebu</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-center">
            <p class="text-gray-500 font-medium">Produk Tersedia</p>
            <span class="bg-blue-100 text-blue-700 p-3 rounded-xl">✓</span>
        </div>
        <h3 class="text-3xl font-bold text-gray-800 mt-5">3</h3>
        <p class="text-sm text-gray-400 mt-2">Status tersedia</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-center">
            <p class="text-gray-500 font-medium">Kategori</p>
            <span class="bg-yellow-100 text-yellow-700 p-3 rounded-xl">🏷️</span>
        </div>
        <h3 class="text-3xl font-bold text-gray-800 mt-5">1</h3>
        <p class="text-sm text-gray-400 mt-2">Kategori produk</p>
    </div>

</section>

<section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-8">
    <h3 class="text-lg font-bold text-gray-800">Informasi Pengelolaan</h3>
    <p class="text-gray-500 text-sm mt-2">
        Gunakan menu Kelola Produk untuk melihat, menambah, dan mengedit data produk Tebu Segar.
    </p>

    <a href="produk.php" class="inline-block mt-5 bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-xl text-sm font-semibold">
        Kelola Produk →
    </a>
</section>

<?php
require_once 'includes/footer.php';
?>