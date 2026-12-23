<?php

// Function untuk mempersingkat deskripsi produk
function singkatDeskripsi($teks, $panjang) {
    if (strlen($teks) <= $panjang) {
        return $teks;
    }

    return substr($teks, 0, $panjang - 3) . "...";
}

// Mengambil data produk dari file JSON
$file = file_get_contents(__DIR__ . "/produk.json");

$dataProduk = json_decode($file, true);

// Mempersingkat deskripsi setiap produk
foreach ($dataProduk as &$produk) {
    $produk["deskripsi"] = singkatDeskripsi(
        $produk["deskripsi"],
        60
    );
}

unset($produk);

// Mengirim data dalam format JSON
header("Content-Type: application/json");

echo json_encode($dataProduk);