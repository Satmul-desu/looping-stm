<?php
$nilaiSiswa = [
    "Budi" => 80,
    "Ani" => 70,
    "Siti" => 90
];
foreach ($nilaiSiswa as $nama => $nilai) {
    if ($nilai >= 75) {
        echo "$nama lulus dengan nilai $nilai <br>";
    } else {
        echo "$nama tidak lulus (nilai: $nilai) <br>";
    }
}
?>
