<?php

// simulasi login 
// variabel: username dan password
// maks coba = 3/5 kali

$uname = "admin";
$pword = "12345";
$maks = 3;
$coba = 0;

// Simulasi Login Tanpa Form
$uname = "admin";
$pword = "12345";
$maks = 3;
$coba = 0;
// Data login yang benar
$uname = "admin";
$pword = "12345";

// Maksimal percobaan
$maks = 3;
$coba = 0;

while ($coba < $maks) {

    // Input username & password
    echo "Masukkan Username: ";
    $inputUser = trim(fgets(STDIN));

    echo "Masukkan Password: ";
    $inputPass = trim(fgets(STDIN));

    // Cek login
    if ($inputUser == $uname && $inputPass == $pword) {
        echo "Login Berhasil! Selamat datang $inputUser\n";
        break;
    } else {
        $coba++;
        echo "Login Gagal! Sisa percobaan: " . ($maks - $coba) . "\n";
    }

    // Jika sudah 3 kali gagal
    if ($coba == $maks) {
        echo "Akun diblokir karena 3x gagal login.\n";
    }
}

?>