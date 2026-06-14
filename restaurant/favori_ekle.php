<?php
session_start();
include("baglanti.php");

header("Content-Type: application/json; charset=UTF-8");

if (!isset($_SESSION["kullanici_id"]) && !isset($_SESSION["musteri_id"])) {
    echo json_encode([
        "durum" => "giris_yok",
        "mesaj" => "Favorilere eklemek için giriş yapmalısınız."
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

$musteri_id = isset($_SESSION["musteri_id"])
    ? intval($_SESSION["musteri_id"])
    : intval($_SESSION["kullanici_id"]);

$yemek_adi = isset($_POST["yemek_adi"]) ? trim($_POST["yemek_adi"]) : "";
$kategori = isset($_POST["kategori"]) ? trim($_POST["kategori"]) : "";

if ($yemek_adi == "") {
    echo json_encode([
        "durum" => "hata",
        "mesaj" => "Yemek adı boş olamaz."
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

$yemek_adi_db = mysqli_real_escape_string($baglanti, $yemek_adi);
$kategori_db = mysqli_real_escape_string($baglanti, $kategori);

$kontrol_sorgu = "
    SELECT id 
    FROM favoriler 
    WHERE musteri_id = '$musteri_id' 
    AND yemek_adi = '$yemek_adi_db'
    LIMIT 1
";

$kontrol = mysqli_query($baglanti, $kontrol_sorgu);

if ($kontrol && mysqli_num_rows($kontrol) > 0) {
    $favori = mysqli_fetch_assoc($kontrol);
    $favori_id = intval($favori["id"]);

    mysqli_query($baglanti, "DELETE FROM favoriler WHERE id = '$favori_id' AND musteri_id = '$musteri_id'");

    echo json_encode([
        "durum" => "silindi",
        "mesaj" => "Favorilerden kaldırıldı."
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

$ekle = "
    INSERT INTO favoriler (musteri_id, yemek_adi, kategori)
    VALUES ('$musteri_id', '$yemek_adi_db', '$kategori_db')
";

if (mysqli_query($baglanti, $ekle)) {
    echo json_encode([
        "durum" => "eklendi",
        "mesaj" => "Favorilere eklendi."
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        "durum" => "hata",
        "mesaj" => "Favori eklenirken hata oluştu."
    ], JSON_UNESCAPED_UNICODE);
}
?>