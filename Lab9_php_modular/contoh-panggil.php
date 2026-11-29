<?php
require_once __DIR__ . '/helpers.php';

echo formatRupiah(150000);
echo e('<script>alert("uji")</script>');
echo "<br>Fahrenheit: " . konversiCelciusKeFahrenheit(25);
echo "<br>Status Nilai: " . tentukanStatusNilai(80);
echo "<br>Total Belanja: Rp " . number_format(hitungTotal(25000, 3), 0, ',', '.');
?>