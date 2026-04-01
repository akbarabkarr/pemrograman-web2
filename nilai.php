<?php
$grade = "B";

switch ($grade) {
    case "A":
        $keterangan = "Sangat Baik";
        break;
    case "B":
        $keterangan = "Baik";
        break;
    case "C":
        $keterangan = "Cukup";
        break;
    case "D":
        $keterangan = "Kurang";
        break;
    default:
        $keterangan = "Sangat Kurang";
}

echo "Grade: $grade <br>";
echo "Keterangan: $keterangan";
?>