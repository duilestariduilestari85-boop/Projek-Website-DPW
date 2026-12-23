<?php
$pageTitle = "Kelola Produk | Tebu Segar";
$activePage = "produk";

require_once 'includes/header.php';
?>

<header class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-8">
    <div>
        <p class="text-sm text-green-700 font-semibold">ADMIN PANEL</p>
        <h2 class="text-3xl font-bold text-gray-800 mt-2">Kelola Produk</h2>
        <p class="text-gray-500 mt-2">Daftar produk Tebu Segar.</p>
    </div>

    <a href="tambah-produk.php" class="bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-xl text-sm font-semibold text-center">
        + Tambah Produk
    </a>
</header>

<section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6">
        <h3 class="text-lg font-bold text-gray-800">Daftar Produk</h3>
        <p class="text-sm text-gray-500">Total: 3 produk</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left min-w-[750px]">
            <caption class="sr-only">Daftar produk Tebu Segar beserta harga, kategori, status, dan tindakan.</caption>

            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm">
                    <th class="px-4 py-4 font-semibold">No.</th>
                    <th class="px-4 py-4 font-semibold">Nama Produk</th>
                    <th class="px-4 py-4 font-semibold">Kategori</th>
                    <th class="px-4 py-4 font-semibold">Harga</th>
                    <th class="px-4 py-4 font-semibold">Status</th>
                    <th class="px-4 py-4 font-semibold">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 text-sm">

                <tr>
                    <td class="px-4 py-5">1</td>
                    <td class="px-4 py-5 font-semibold text-gray-800">Tebu Segar Ukuran Kecil</td>
                    <td class="px-4 py-5 text-gray-600">Tebu Segar</td>
                    <td class="px-4 py-5 text-gray-700">Rp2.000</td>
                    <td class="px-4 py-5">
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Tersedia</span>
                    </td>
                    <td class="px-4 py-5">
                        <div class="flex gap-2">
                            <a href="edit-produk.php" class="bg-blue-100 text-blue-700 px-3 py-2 rounded-lg font-medium hover:bg-blue-200">Edit</a>
                            <a href="#" class="btn-hapus bg-red-100 text-red-700 px-3 py-2 rounded-lg font-medium hover:bg-red-200">Hapus</a>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td class="px-4 py-5">2</td>
                    <td class="px-4 py-5 font-semibold text-gray-800">Tebu Segar Ukuran Sedang</td>
                    <td class="px-4 py-5 text-gray-600">Tebu Segar</td>
                    <td class="px-4 py-5 text-gray-700">Rp5.000</td>
                    <td class="px-4 py-5">
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">Stok Sedikit</span>
                    </td>
                    <td class="px-4 py-5">
                        <div class="flex gap-2">
                            <a href="edit-produk.php" class="bg-blue-100 text-blue-700 px-3 py-2 rounded-lg font-medium hover:bg-blue-200">Edit</a>
                            <a href="#" class="btn-hapus bg-red-100 text-red-700 px-3 py-2 rounded-lg font-medium hover:bg-red-200">Hapus</a>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td class="px-4 py-5">3</td>
                    <td class="px-4 py-5 font-semibold text-gray-800">Tebu Segar Ukuran Besar</td>
                    <td class="px-4 py-5 text-gray-600">Tebu Segar</td>
                    <td class="px-4 py-5 text-gray-700">Rp10.000</td>
                    <td class="px-4 py-5">
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">Habis</span>
                    </td>
                    <td class="px-4 py-5">
                        <div class="flex gap-2">
                            <a href="edit-produk.php" class="bg-blue-100 text-blue-700 px-3 py-2 rounded-lg font-medium hover:bg-blue-200">Edit</a>
                            <a href="#" class="btn-hapus bg-red-100 text-red-700 px-3 py-2 rounded-lg font-medium hover:bg-red-200">Hapus</a>
                        </div>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

</section>

<!-- Modal Konfirmasi Hapus -->
<div id="hapusModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-6 w-full max-w-sm mx-4 shadow-xl text-center">
        <h3 class="text-xl font-bold text-gray-800 mb-3">
            Konfirmasi Hapus
        </h3>

        <p class="text-gray-500 mb-6">
            Apakah Anda yakin ingin menghapus produk ini?
        </p>

        <div class="flex justify-center gap-3">
            <button id="batalHapus" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg">
                Batal
            </button>

            <button id="konfirmasiHapus" class="bg-red-600 text-white px-4 py-2 rounded-lg">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>