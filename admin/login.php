<?php
session_start();

require_once '../includes/koneksi.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare(
            "SELECT id, username, password FROM admin WHERE username = :username LIMIT 1"
        );

        $stmt->execute([
            ':username' => $username
        ]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}

$pageTitle = "Login Admin | Tebu Segar";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f4f8f4;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4">

    <main class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <span class="text-3xl">🌱</span>
            </div>

            <h1 class="text-2xl font-bold text-gray-800">
                Tebu Segar
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                Admin Dashboard
            </p>
        </div>

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-800">
                Selamat Datang!
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Silakan login untuk mengelola website.
            </p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="mb-5 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="space-y-5">

            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                    Username
                </label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username"
                    value="<?= htmlspecialchars($username) ?>"
                    autocomplete="username"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-3 rounded-xl transition duration-200"
            >
                Login
            </button>

        </form>

        <div class="text-center mt-6">
            <a href="../index.php" class="text-sm text-green-700 hover:text-green-900 font-medium">
                ← Kembali ke Website
            </a>
        </div>

        <p class="text-xs text-gray-400 text-center mt-8">
            &copy; 2026 Tebu Segar. All rights reserved.
        </p>

    </main>

    <script src="../assets/js/main.js"></script>

</body>
</html>