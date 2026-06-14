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

$baslik = isset($_POST["baslik"]) ? trim($_POST["baslik"]) : "";
$tarih = isset($_POST["tarih"]) ? trim($_POST["tarih"]) : "";

if ($baslik == "" || $tarih == "") {
    header("Location: profile.php?ozelgun=hata");
    exit();
}

$baslik_db = mysqli_real_escape_string($baglanti, $baslik);
$tarih_db = mysqli_real_escape_string($baglanti, $tarih);

$ekle = "
    INSERT INTO ozel_gunler (musteri_id, baslik, tarih)
    VALUES ('$musteri_id', '$baslik_db', '$tarih_db')
";

if (mysqli_query($baglanti, $ekle)) {
    header("Location: profile.php?ozelgun=ok");
    exit();
} else {
    header("Location: profile.php?ozelgun=hata");
    exit();
}
?>