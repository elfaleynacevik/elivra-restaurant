<?php
session_start();
include("baglanti.php");

header("Content-Type: application/json; charset=UTF-8");

if (!isset($_SESSION["kullanici_id"]) && !isset($_SESSION["musteri_id"])) {
    echo json_encode([], JSON_UNESCAPED_UNICODE);
    exit();
}

$musteri_id = isset($_SESSION["musteri_id"])
    ? intval($_SESSION["musteri_id"])
    : intval($_SESSION["kullanici_id"]);

$sorgu = "
    SELECT yemek_adi 
    FROM favoriler 
    WHERE musteri_id = '$musteri_id'
";

$sonuc = mysqli_query($baglanti, $sorgu);

$favoriler = [];

if ($sonuc) {
    while ($satir = mysqli_fetch_assoc($sonuc)) {
        $favoriler[] = $satir["yemek_adi"];
    }
}

echo json_encode($favoriler, JSON_UNESCAPED_UNICODE);
?>