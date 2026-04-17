<?php
$angka = 1;
$total = 0;

do {
    $total = $total + $angka;
    echo "Angka: " . $angka . "\n";
    $angka++;
} while ($angka <= 5);

echo "Total: " . $total;
?>