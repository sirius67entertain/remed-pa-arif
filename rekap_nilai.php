<?php
$nilai = [78, 55, 90, 64, 82, 47];
$kkm = 75;

$lulus = 0;
$belum_lulus = 0;

foreach ($nilai as $n) {
    if ($n >= $kkm) {
        echo "$n - Lulus\n";
        $lulus++;
    } else {
        echo "$n - Belum Lulus\n";
        $belum_lulus++;
    }
}

$rata_rata = array_sum($nilai) / count($nilai);

echo "Lulus: $lulus, Belum lulus: $belum_lulus\n";
echo "Rata-rata: " . number_format($rata_rata, 2) . "\n";
?>