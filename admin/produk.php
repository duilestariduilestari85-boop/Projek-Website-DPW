<?php
require_once 'includes/proteksi.php';
require_once '../includes/koneksi.php';

$pageTitle = "Kelola Produk | Tebu Segar";
$activePage = "produk";

// Ambil seluruh produk dari database
$stmt = $pdo->query("SELECT * FROM produk ORDER BY id ASC");
$dataProduk = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

<?php if (isset($_GET['sukses'])): ?>
    <?php
    $pesanSukses = [
        'tambah' => 'Produk berhasil ditambahkan.',
        'ubah' => 'Produk berhasil diperbarui.',
        'hapus' => 'Produk berhasil dihapus.'
    ];
    ?>

    <?php if (isset($pesanSukses[$_GET['sukses']])): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-6">
            <?= htmlspecialchars($pesanSukses[$_GET['sukses']]) ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6">
        <h3 class="text-lg font-bold text-gray-800">Daftar Produk</h3>
        <p class="text-sm text-gray-500">
            Total: <?= count($dataProduk) ?> produk
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left min-w-[750px]">
            <caption class="sr-only">
                Daftar produk Tebu Segar beserta harga, kategori, status, dan tindakan.
            </caption>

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

                <?php if (empty($dataProduk)): ?>
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            Belum ada produk.
                        </td>
                    </tr>
                <?php else: ?>

                    <?php foreach ($dataProduk as $index => $produk): ?>
                        <?php
                        $stokProduk = (int) $produk['stok'];

                        if ($stokProduk <= 0) {
                            $status = "Habis";
                            $warnaStatus = "bg-red-100 text-red-700";
                        } elseif ($stokProduk <= 5) {
                            $status = "Stok Sedikit";
                            $warnaStatus = "bg-yellow-100 text-yellow-700";
                        } else {
                            $status = "Tersedia";
                            $warnaStatus = "bg-green-100 text-green-700";
                        }
                        ?>

                        <tr>
                            <td class="px-4 py-5">
                                <?= $index + 1 ?>
                            </td>

                            <td class="px-4 py-5 font-semibold text-gray-800">
                                <?= htmlspecialchars($produk['nama']) ?>
                            </td>

                            <td class="px-4 py-5 text-gray-600">
                                <?= htmlspecialchars($produk['kategori']) ?>
                            </td>

                            <td class="px-4 py-5 text-gray-700">
                                Rp<?= number_format((float) $produk['harga'], 0, ',', '.') ?>
                            </td>

                            <td class="px-4 py-5">
                                <span class="<?= $warnaStatus ?> px-3 py-1 rounded-full text-xs font-semibold">
                                    <?= $status ?>
                                </span>
                            </td>

                            <td class="px-4 py-5">
                                <div class="flex gap-2">
                                    <a
                                        href="edit-produk.php?id=<?= (int) $produk['id'] ?>"
                                        class="bg-blue-100 text-blue-700 px-3 py-2 rounded-lg font-medium hover:bg-blue-200"
                                    >
                                        Edit
                                    </a>

                                    <a
                                        href="hapus-produk.php?id=<?= (int) $produk['id'] ?>"
                                        class="btn-hapus bg-red-100 text-red-700 px-3 py-2 rounded-lg font-medium hover:bg-red-200"
                                    >
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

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

<?php require_once 'includes/footer.php'; ?>