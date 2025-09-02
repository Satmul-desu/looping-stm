<?php
$film = [
    ["Avengers", 9],
    ["Spiderman", 7],
    ["Batman", 8],
    ["Frozen", 6]
];
foreach ($film as $f) {
    if ($f[1] >= 8) {
        echo "Film: $f[0], Rating: $f[1] <br>";
    }
}
?>