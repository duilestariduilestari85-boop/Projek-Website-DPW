<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin | Tebu Segar') ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body.dark-mode {
            background-color: #111827 !important;
        }

        body.dark-mode main {
            background-color: #111827 !important;
        }

        body.dark-mode section.bg-white,
        body.dark-mode section > div.bg-white {
            background-color: #1f2937 !important;
        }

        body.dark-mode main h2,
        body.dark-mode main h3 {
            color: #f9fafb !important;
        }

        body.dark-mode main p {
            color: #d1d5db;
        }
    </style>
</head>

<body class="bg-gray-50">
<div class="min-h-screen flex flex-col md:flex-row">

    <aside class="w-full md:w-64 md:flex-shrink-0 bg-green-900 text-white p-6">
        <h1 class="text-2xl font-bold mb-2 text-[#F5F5E8]">
            🌱 Tebu Segar
        </h1>

        <p class="text-green-200 text-sm mb-4">Admin Panel</p>

        <p class="text-green-100 text-sm mb-8">
            👤 <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>
        </p>

        <nav class="space-y-2">
            <a href="dashboard.php"
               class="block <?= ($activePage ?? '') === 'dashboard' ? 'bg-green-700 text-white font-semibold' : 'text-green-100 hover:bg-green-800' ?> px-4 py-3 rounded-xl">
                Dashboard
            </a>

            <a href="produk.php"
               class="block <?= ($activePage ?? '') === 'produk' ? 'bg-green-700 text-white font-semibold' : 'text-green-100 hover:bg-green-800' ?> px-4 py-3 rounded-xl">
                Kelola Produk
            </a>

            <a href="../index.php" class="block text-green-100 hover:bg-green-800 px-4 py-3 rounded-xl">
                Kembali ke Website
            </a>
        </nav>

        <div class="mt-10 pt-6 border-t border-green-700">
            <a href="logout.php" class="block text-green-200 hover:text-white px-4 py-2">
                🚪 Logout
            </a>
        </div>
    </aside>

    <main class="flex-grow p-6 md:p-10">