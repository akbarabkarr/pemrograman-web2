<?php
// contoh variabel pada php
$nama = "Andi";
$nilai = 85; 

if ($nilai >= 80 && $nilai <= 100){
    $pesan = "Selamat $nama, Nilai anda adalah A.";
} elseif($nilai >= 70 && $nilai < 80){
    $pesan = "Selamat $nama, Nilai anda adalah B.";
} elseif($nilai >= 60 && $nilai < 70){
    $pesan = "Selamat $nama, Nilai anda adalah C.";
} elseif($nilai >= 50 && $nilai < 60){
    $pesan = "Selamat $nama, Nilai anda adalah D.";
} else {
    $pesan = "Maaf $nama, Nilai anda adalah E.";
}

echo "<br>$pesan";


switch ($variable) {
    case 'value':
        # code...
        break;

    default:
        # code...
        break;
}