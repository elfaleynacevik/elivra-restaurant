<?php
session_start();
include("baglanti.php");

header("Content-Type: application/json; charset=UTF-8");

if (!isset($_SESSION["kullanici_id"]) && !isset($_SESSION["musteri_id"])) {
    echo json_encode([
        "durum" => "giris_yok"
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

$musteri_id = isset($_SESSION["musteri_id"])
    ? intval($_SESSION["musteri_id"])
    : intval($_SESSION["kullanici_id"]);

$id = isset($_POST["id"]) ? intval($_POST["id"]) : 0;

if ($id <= 0) {
    echo json_encode([
        "durum" => "hata"
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

$sil = "
    DELETE FROM favoriler 
    WHERE id = '$id' 
    AND musteri_id = '$musteri_id'
";

if (mysqli_query($baglanti, $sil)) {
    echo json_encode([
        "durum" => "silindi"
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        "durum" => "hata"
    ], JSON_UNESCAPED_UNICODE);
}
?>