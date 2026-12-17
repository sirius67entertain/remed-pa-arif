<?php
$buku_tulis = 5000 * 4;
$pulpen     = 3000 * 3;
$penggaris  = 4000 * 2;

$subtotal = $buku_tulis + $pulpen + $penggaris;

$diskon = 0;
if ($subtotal >= 30000) {
    $diskon = $subtotal * 0.10;
}

$total_bayar = $subtotal - $diskon;

echo "Subtotal: " . $subtotal . "\n";
echo "Diskon: " . $diskon . "\n";
echo "Total bayar: " . $total_bayar . "\n";
?>