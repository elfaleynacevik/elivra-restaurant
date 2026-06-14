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

$adsoyad = isset($_POST["adsoyad"]) ? trim($_POST["adsoyad"]) : "";
$email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$telefon = isset($_POST["telefon"]) ? trim($_POST["telefon"]) : "";

if ($adsoyad == "" || $email == "" || $telefon == "") {
    header("Location: profile.php?profil=hata");
    exit();
}

$adsoyad_db = mysqli_real_escape_string($baglanti, $adsoyad);
$email_db = mysqli_real_escape_string($baglanti, $email);
$telefon_db = mysqli_real_escape_string($baglanti, $telefon);

$guncelle = "
    UPDATE musteriler
    SET 
        adsoyad = '$adsoyad_db',
        email = '$email_db',
        telefon = '$telefon_db'
    WHERE id = '$musteri_id'
";

if (mysqli_query($baglanti, $guncelle)) {

    $_SESSION["adsoyad"] = $adsoyad;
    $_SESSION["email"] = $email;
    $_SESSION["telefon"] = $telefon;
    $_SESSION["musteri_adsoyad"] = $adsoyad;

    header("Location: profile.php?profil=ok");
    exit();

} else {
    header("Location: profile.php?profil=hata");
    exit();
}
?>