<?php

$baglanti = mysqli_connect(
    "10.100.254.4",
    "elivrare_elivrae",
    "Aleynaelif05.",
    "elivrare_elivrae",
    3306
);

if (!$baglanti) {
    die("Veritabanı bağlantısı başarısız: " . mysqli_connect_error());
}

mysqli_set_charset($baglanti, "utf8");

?>