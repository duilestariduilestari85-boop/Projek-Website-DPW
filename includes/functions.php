<?php

// Mengubah angka menjadi format Rupiah
function formatRupiah($angka)
{
    return 'Rp' . number_format($angka, 0, ',', '.');
}

// Memotong deskripsi produk agar tidak terlalu panjang
function singkatDeskripsi($teks, $panjang = 60)
{
    if (strlen($teks) > $panjang) {
        return substr($teks, 0, $panjang) . '...';
    }

    return $teks;
}

// Mengubah nama kategori menjadi format yang lebih rapi
function formatKategori($kategori)
{
    return ucfirst(strtolower($kategori));
}

?>