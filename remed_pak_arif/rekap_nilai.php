<?php

const KKM = 75;
$daftarNilai = [78, 55, 90, 64, 82, 47];

$lulus = 0;
$belumLulus = 0;
$total = 0;

foreach ($daftarNilai as $nilai) {
    $total += $nilai;

    if ($nilai >= KKM) {
        $status = "Lulus";
        $lulus++;
    } else {
        $status = "Belum Lulus";
        $belumLulus++;
    }

    echo "$nilai - $status<br>";
}

$rataRata = $total / count($daftarNilai);
$rataRataFormat = number_format($rataRata, 2);

echo "Lulus: $lulus, Belum lulus: $belumLulus<br>";
echo "Rata-rata: $rataRataFormat";