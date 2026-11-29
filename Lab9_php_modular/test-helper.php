<?php

require_once 'helpers/functions.php';

echo "<h2>Pengujian Helper Library</h2>";

echo "<h3>1. Format Rupiah</h3>";
echo formatRupiah(150000);

echo "<hr>";

echo "<h3>2. Hitung Diskon</h3>";
echo "Diskon 10% dari Rp 100.000 = ";
echo formatRupiah(hitungDiskon(100000, 10));

echo "<hr>";

echo "<h3>3. Validasi Email</h3>";
$email = "user@gmail.com";

if (validasiEmail($email)) {
    echo "Email valid";
} else {
    echo "Email tidak valid";
}

echo "<hr>";

echo "<h3>4. Ringkas Teks</h3>";
$teks = "PHP modular memungkinkan kode program menjadi lebih terstruktur dan mudah digunakan kembali.";

echo ringkasTeks($teks, 30);

echo "<hr>";

echo "<h3>5. Escape HTML</h3>";
echo e("<script>alert('Hello');</script>");

?>