<?php

require_once __DIR__ . '/koneksi.php';

$query = "SELECT * FROM produk ORDER BY id ASC";
$stmt = $pdo->query($query);

$dataProduk = $stmt->fetchAll(PDO::FETCH_ASSOC);