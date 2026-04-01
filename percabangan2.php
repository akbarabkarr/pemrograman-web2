<?php
// contoh variabel pada php
$nama = "Andi";
$nilai = 105;// contoh nilai tidak valid 

// pengecekan nilai valid atau tidak
if ("$nilai < 0 || $nilai > 100") {
    echo "Nilai tidak valid <br>";
} elseif ($nilai >= 90) {
    echo "Nilai Anda A <br>";
} elseif ($nilai >= 80) {
    echo "Nilai Anda B <br>";
} elseif ($nilai >= 70) {
    echo "Nilai Anda c <br>";
} elseif ($nilai >= 60) {
    echo "Nilai Anda D <br>";
} else {
    echo "Nilai Anda E <br>";
}

echo "Selamat $nama Nilai anda adalah $nilai. ";