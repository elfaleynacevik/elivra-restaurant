<?php
session_start();
include("baglanti.php");

header("Content-Type: application/json; charset=UTF-8");

$kisi = isset($_GET["kisi"]) ? intval($_GET["kisi"]) : 0;
$tarih = isset($_GET["tarih"]) ? mysqli_real_escape_string($baglanti, $_GET["tarih"]) : "";

if ($kisi <= 0 || $tarih == "") {
    echo json_encode([]);
    exit();
}

$saatler = ["18:00", "18:30", "19:00", "19:30", "20:00", "20:30", "21:00", "21:30"];

$sonuc = [];

foreach ($saatler as $saat) {

    $sorgu = "
        SELECT COUNT(*) AS uygun_masa
        FROM masalar
        WHERE kapasite >= $kisi
        AND aktif = 1
        AND id NOT IN (
            SELECT masa_id 
            FROM rezervasyonlar 
            WHERE tarih = '$tarih'
            AND saat = '$saat'
            AND masa_id IS NOT NULL
        )
    ";

    $kontrol = mysqli_query($baglanti, $sorgu);

    if (!$kontrol) {
        echo json_encode([]);
        exit();
    }

    $satir = mysqli_fetch_assoc($kontrol);

    $sonuc[] = [
        "saat" => $saat,
        "uygun" => $satir["uygun_masa"] > 0
    ];
}

echo json_encode($sonuc, JSON_UNESCAPED_UNICODE);
?>