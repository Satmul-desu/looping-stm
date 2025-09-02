<?php
for ($baris = 1; $baris <= 3; $baris++) {
    for ($kolom = 1; $kolom <= 4; $kolom++) {
        echo "* ";
    }
    echo "<br>";
}
echo "<hr>";

for ($i = 1; $i <= 5; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "<br>";
}
echo "<hr>";

for ($i = 4; $i >= 1; $i--) {
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "<br>";
}
echo"<hr>";

$tinggi = 5;

for ($i = 1; $i <= $tinggi; $i++) {
    // spasi di depan
    for ($j = $tinggi; $j > $i; $j--) {
        echo "&nbsp;"; // pakai spasi HTML 
    }
    // bintang
    for ($k = 1; $k <= (2 * $i - 1); $k++) {
        echo "*";
    }
    echo "<br>";
}


?>