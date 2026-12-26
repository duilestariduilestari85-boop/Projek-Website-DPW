<?php
require_once 'includes/proteksi.php';
require_once '../includes/koneksi.php';

// Ambil ID produk dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Periksa ID
if (!$id || $id < 1) {
    header("Location: produk.php");
    exit;
}

// Periksa apakah produk tersedia
$stmt = $pdo->prepare("SELECT id FROM produk WHERE id = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produk) {
    header("Location: produk.php");
    exit;
}

// Hapus produk dari database
$stmt = $pdo->prepare("DELETE FROM produk WHERE id = ?");
$stmt->execute([$id]);

// Kembali ke halaman Kelola Produk
header("Location: produk.php?sukses=hapus");
exit;