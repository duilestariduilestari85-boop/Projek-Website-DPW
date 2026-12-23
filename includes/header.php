<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Tebu Segar') ?></title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { corePlugins: { preflight: false } };
  </script>

  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<header class="site-header">
  <div class="container navbar">
    <a href="index.php" class="brand">Tebu<span>Segar.</span></a>

    <button type="button" id="menuToggle" class="menu-toggle" aria-label="Buka menu">
      ☰
    </button>

    <nav class="nav-links" id="navLinks">
      <a href="index.php" class="<?= ($activePage ?? '') === 'beranda' ? 'active' : '' ?>">Beranda</a>
      <a href="katalog.php" class="<?= ($activePage ?? '') === 'katalog' ? 'active' : '' ?>">Katalog</a>
      <a href="tentang.php" class="<?= ($activePage ?? '') === 'tentang' ? 'active' : '' ?>">Tentang</a>
      <a href="kontak.php" class="<?= ($activePage ?? '') === 'kontak' ? 'active' : '' ?>">Kontak</a>
    </nav>

    <button type="button" id="themeToggle" class="theme-toggle" aria-label="Ganti tema">
      🌙
    </button>
  </div>
</header>

<main>