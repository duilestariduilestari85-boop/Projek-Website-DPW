<?php
require_once '../includes/koneksi.php';

$pageTitle = "Tambah Produk | Tebu Segar";
$activePage = "produk";

$error = [];

$nama = "";
$kategori = "";
$harga = "";
$stok = "";
$deskripsi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $harga = trim($_POST["harga"] ?? "");
    $stok = trim($_POST["stok"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    // Validasi nama produk
    if (strlen($nama) < 3) {
        $error[] = "Nama produk minimal 3 karakter.";
    }

    // Validasi nama duplikat
    if ($nama !== "") {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM produk WHERE nama = ?"
        );
        $stmt->execute([$nama]);

        if ($stmt->fetchColumn() > 0) {
            $error[] = "Nama produk sudah dipakai, gunakan nama lain.";
        }
    }

    // Validasi kategori
    if ($kategori !== "Tebu Segar") {
        $error[] = "Kategori produk tidak valid.";
    }

    // Validasi harga
    if (!is_numeric($harga) || $harga < 0) {
        $error[] = "Harga harus berupa angka dan tidak boleh negatif.";
    }

    // Validasi stok
    if (
        filter_var($stok, FILTER_VALIDATE_INT) === false ||
        (int) $stok < 0
    ) {
        $error[] = "Stok harus berupa bilangan bulat dan tidak boleh negatif.";
    }

    // Validasi deskripsi
    if (strlen($deskripsi) < 10) {
        $error[] = "Deskripsi produk minimal 10 karakter.";
    }

    // Simpan produk jika tidak ada error
    if (empty($error)) {
        $gambar = "assets/img/placeholder-produk.svg";

        $stmt = $pdo->prepare(
            "INSERT INTO produk
            (nama, kategori, harga, stok, deskripsi, gambar)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $nama,
            $kategori,
            $harga,
            $stok,
            $deskripsi,
            $gambar
        ]);

        header("Location: produk.php?sukses=tambah");
        exit;
    }
}

require_once 'includes/header.php';
?>

<header class="mb-8">
    <p class="text-sm text-green-700 font-semibold">ADMIN PANEL</p>
    <h2 class="text-3xl font-bold text-gray-800 mt-2">Tambah Produk</h2>
    <p class="text-gray-500 mt-2">
        Masukkan informasi produk baru Tebu Segar.
    </p>
</header>

<section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 max-w-3xl">

    <?php if (!empty($error)): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6">
            <ul class="list-disc pl-5 space-y-1">
                <?php foreach ($error as $pesan): ?>
                    <li><?= htmlspecialchars($pesan) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="tambah-produk.php" method="POST" class="space-y-6">

        <div>
            <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">
                Nama Produk
            </label>
            <input
                type="text"
                id="nama"
                name="nama"
                value="<?= htmlspecialchars($nama) ?>"
                placeholder="Contoh: Tebu Segar Ukuran Kecil"
                required
                minlength="3"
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
                <option value="">Pilih kategori</option>
                <option value="Tebu Segar" <?= $kategori === "Tebu Segar" ? "selected" : "" ?>>
                    Tebu Segar
                </option>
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
                value="<?= htmlspecialchars($harga) ?>"
                min="0"
                step="500"
                placeholder="Masukkan harga dalam Rupiah"
                required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
            >
        </div>

        <div>
            <label for="stok" class="block text-sm font-semibold text-gray-700 mb-2">
                Stok Produk
            </label>
            <input
                type="number"
                id="stok"
                name="stok"
                value="<?= htmlspecialchars($stok) ?>"
                min="0"
                step="1"
                placeholder="Masukkan jumlah stok"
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
                placeholder="Tuliskan deskripsi produk..."
                required
                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
            ><?= htmlspecialchars($deskripsi) ?></textarea>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-4">
            <button
                type="submit"
                class="bg-green-700 hover:bg-green-800 text-white font-semibold px-6 py-3 rounded-xl"
            >
                Simpan Produk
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