<?php
$pageTitle = "Edit Produk | Tebu Segar";
$activePage = "produk";

require_once 'includes/header.php';
?>

<header class="mb-8">
    <p class="text-sm text-green-700 font-semibold">ADMIN PANEL</p>
    <h2 class="text-3xl font-bold text-gray-800 mt-2">Edit Produk</h2>
    <p class="text-gray-500 mt-2">Perbarui informasi produk Tebu Segar.</p>
</header>

<section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 max-w-3xl">

    <form action="#" method="POST" enctype="multipart/form-data" class="space-y-6">

        <div>
            <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">
                Nama Produk
            </label>
            <input
                type="text"
                id="nama"
                name="nama"
                value="Tebu Segar Ukuran Kecil"
                required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
            >
        </div>

        <div>
            <label for="kategori" class="block text-sm font-semibold text-gray-700 mb-2">
                Kategori
            </label>
            <select
                id="kategori"
                name="kategori"
                required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
            >
                <option value="Tebu Segar" selected>Tebu Segar</option>
            </select>
        </div>

        <div>
            <label for="harga" class="block text-sm font-semibold text-gray-700 mb-2">
                Harga Produk
            </label>
            <input
                type="number"
                id="harga"
                name="harga"
                value="2000"
                min="0"
                step="500"
                required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
            >
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">
                Deskripsi Produk
            </label>
            <textarea
                id="deskripsi"
                name="deskripsi"
                rows="4"
                minlength="10"
                required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
            >Tebu segar ukuran kecil dengan kualitas pilihan.</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Gambar Produk Saat Ini
            </label>

            <div class="flex items-center gap-4">
                <div class="w-24 h-24 bg-green-50 rounded-xl flex items-center justify-center">
                    <span class="text-4xl">🌱</span>
                </div>
                <p class="text-sm text-gray-500">Gambar produk saat ini.</p>
            </div>
        </div>

        <div>
            <label for="gambar" class="block text-sm font-semibold text-gray-700 mb-2">
                Ganti Gambar Produk
            </label>
            <input
                type="file"
                id="gambar"
                name="gambar"
                accept="image/*"
                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm text-gray-600"
            >
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-4">
            <button
                type="submit"
                class="bg-green-700 hover:bg-green-800 text-white font-semibold px-6 py-3 rounded-xl"
            >
                Simpan Perubahan
            </button>

            <a
                href="produk.php"
                class="text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-6 py-3 rounded-xl"
            >
                Batal
            </a>
        </div>

    </form>

</section>

<?php require_once 'includes/footer.php'; ?>