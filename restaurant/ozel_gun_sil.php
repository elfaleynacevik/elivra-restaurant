<?php
session_start();
include("baglanti.php");

if (!isset($_SESSION["kullanici_id"]) && !isset($_SESSION["musteri_id"])) {
    header("Location: login.php");
    exit();
}

$musteri_id = isset($_SESSION["musteri_id"])
    ? intval($_SESSION["musteri_id"])
    : intval($_SESSION["kullanici_id"]);

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

if ($id > 0) {
    mysqli_query($baglanti, "
        DELETE FROM ozel_gunler
        WHERE id = '$id'
        AND musteri_id = '$musteri_id'
    ");
}

header("Location: profile.php?ozelgun=silindi");
exit();
?>