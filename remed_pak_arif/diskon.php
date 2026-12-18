<?php

$hargaBuku = 5000;
$jumlahBuku = 4;

$hargaPulpen = 3000;
$jumlahPulpen = 3;

$hargaPenggaris = 4000;
$jumlahPenggaris = 2;

$subtotal = ($hargaBuku * $jumlahBuku) + ($hargaPulpen * $jumlahPulpen) + ($hargaPenggaris * $jumlahPenggaris);
$diskon = ($subtotal >= 30000) ? $subtotal * 0.1 : 0;
$totalBayar = $subtotal - $diskon;

echo "Subtotal: $subtotal" . PHP_EOL;
echo "Diskon: $diskon" . PHP_EOL;
echo "Total bayar: $totalBayar" . PHP_EOL;
