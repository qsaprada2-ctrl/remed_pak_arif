<?php

const KKM = 75;

$dataSiswa = [
    ["nama" => "Raka", "nilai" => [88, 76, 92]],
    ["nama" => "Sinta", "nilai" => [65, 70, 60]],
    ["nama" => "Fajar", "nilai" => [95, 90, 98]],
    ["nama" => "Maya", "nilai" => [72, 68, 80]]
];

function hitungRata(array $nilai): float
{
    return array_sum($nilai) / count($nilai);
}

function tentukanGrade(float $rata): string
{
    return match (true) {
        $rata >= 85 => "A",
        $rata >= 75 => "B",
        $rata >= 65 => "C",
        $rata >= 55 => "D",
        default => "E",
    };
}

$totalRataKelas = 0;
$namaTertinggi = "";
$nilaiTertinggi = 0;

foreach ($dataSiswa as $siswa) {
    $nama = $siswa["nama"];
    $rata = hitungRata($siswa["nilai"]);
    $grade = tentukanGrade($rata);
    $status = ($rata >= KKM) ? "Lulus" : "Belum Lulus";
    $rataFormat = number_format($rata, 2);

    $totalRataKelas += $rata;

    if ($namaTertinggi === "" || $rata > $nilaiTertinggi) {
        $nilaiTertinggi = $rata;
        $namaTertinggi = $nama;
    }

    echo "$nama | $rataFormat | $grade | $status<br>";
}

$rataKelas = $totalRataKelas / count($dataSiswa);

echo "Rata-rata kelas: " . number_format($rataKelas, 2) . "<br>";
echo "Tertinggi: $namaTertinggi (" . number_format($nilaiTertinggi, 2) . ")";