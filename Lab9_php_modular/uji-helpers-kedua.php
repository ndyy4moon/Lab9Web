<?php
require_once __DIR__ . '/helpers.php';

echo "Konversi suhu: " . konversiCelciusKeFahrenheit(30) . " Fahrenheit";
echo "<br>Status nilai: " . tentukanStatusNilai(90);
echo "<br>Total belanja: Rp " . number_format(hitungTotal(10000, 5), 0, ',', '.');
?>