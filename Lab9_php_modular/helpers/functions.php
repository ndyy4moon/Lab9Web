<?php

function formatRupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon($harga, $persen)
{
    return $harga * ($persen / 100);
}

function validasiEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks($teks, $maksimal = 50)
{
    if (strlen($teks) <= $maksimal) {
        return $teks;
    }

    return substr($teks, 0, $maksimal) . '...';
}

function e($data)
{
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

?>