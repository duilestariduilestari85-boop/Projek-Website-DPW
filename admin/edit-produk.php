<?php
require_once 'includes/proteksi.php';
require_once '../includes/koneksi.php';

$pageTitle = "Edit Produk | Tebu Segar";
$activePage = "produk";

$error = [];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: produk.php");
    exit;
}

// Ambil data produk
$stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produk) {
    header("Location: produk.php");
    exit;
}

// Isi nilai awal dari database
$nama = $produk['nama'];
$kategori = $produk['kategori'];
$harga = $produk['harga'];
$stok = $produk['stok'];
$deskripsi = $produk['deskripsi'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $harga = trim($_POST["harga"] ?? "");
    $stok = trim($_POST["stok"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    // Validasi nama
    if (strlen($nama) < 3) {
        $error[] = "Nama produk minimal 3 karakter.";
    }

    // Validasi nama produk duplikat
    if ($nama !== "") {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM produk WHERE nama = ? AND id != ?"
        );
        $stmt->execute([$nama, $id]);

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

    // Simpan perubahan jika tidak ada error
    if (empty($error)) {
        $stmt = $pdo->prepare(
            "UPDATE produk
            SET nama = ?, kategori = ?, harga = ?, stok = ?, deskripsi = ?
            WHERE id = ?"
        );

        $stmt->execute([
            $nama,
            $kategori,
            $harga,
            $stok,
            $deskripsi,
            $id
        ]);

        header("Location: produk.php?sukses=ubah");
        exit;
    }
}

require_once 'includes/header.php';
?>

<header class="mb-8">
    <p class="text-sm text-green-700 font-semibold">ADMIN PANEL</p>
    <h2 class="text-3xl font-bold text-gray-800 mt-2">Edit Produk</h2>
    <p class="text-gray-500 mt-2">
        Perbarui informasi produk Tebu Segar.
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

    <form action="edit-produk.php?id=<?= (int) $id ?>" method="POST" class="space-y-6">

        <div>
            <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">
                Nama Produk
            </label>
            <input
                type="text"
                id="nama"
                name="nama"
                value="<?= htmlspecialchars($nama) ?>"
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
                value="<?= htmlspecialchars((string) $harga) ?>"
                min="0"
                step="500"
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
                value="<?= htmlspecialchars((string) $stok) ?>"
                min="0"
                step="1"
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
            ><?= htmlspecialchars($deskripsi) ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Gambar Produk Saat Ini
            </label>

            <div class="flex items-center gap-4">
                <div class="w-24 h-24 bg-green-50 rounded-xl flex items-center justify-center">
                    <span class="text-4xl">🌱</span>
                </div>
                <p class="text-sm text-gray-500">
                    Gambar produk saat ini dipertahankan.
                </p>
            </div>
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