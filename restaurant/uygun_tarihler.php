<?php
session_start();
include("baglanti.php");

header("Content-Type: application/json; charset=UTF-8");

$kisi = isset($_GET["kisi"]) ? intval($_GET["kisi"]) : 0;

if ($kisi <= 0) {
    echo json_encode([]);
    exit();
}

$saatler = ["18:00", "18:30", "19:00", "19:30", "20:00", "20:30", "21:00", "21:30"];

$gunler = [
    "Monday" => "Pazartesi",
    "Tuesday" => "Salı",
    "Wednesday" => "Çarşamba",
    "Thursday" => "Perşembe",
    "Friday" => "Cuma",
    "Saturday" => "Cumartesi",
    "Sunday" => "Pazar"
];

$aylar = [
    "01" => "Ocak",
    "02" => "Şubat",
    "03" => "Mart",
    "04" => "Nisan",
    "05" => "Mayıs",
    "06" => "Haziran",
    "07" => "Temmuz",
    "08" => "Ağustos",
    "09" => "Eylül",
    "10" => "Ekim",
    "11" => "Kasım",
    "12" => "Aralık"
];

$sonuc = [];

for ($i = 0; $i < 30; $i++) {

    $tarih = date("Y-m-d", strtotime("+$i day"));
    $gunIngilizce = date("l", strtotime($tarih));
    $gunNo = date("d", strtotime($tarih));
    $ayNo = date("m", strtotime($tarih));

    $uygun = false;

    if ($gunIngilizce != "Sunday") {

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

            if ($satir["uygun_masa"] > 0) {
                $uygun = true;
                break;
            }
        }
    }

    $sonuc[] = [
        "tarih" => $tarih,
        "gun" => $gunler[$gunIngilizce],
        "gun_no" => $gunNo,
        "ay" => $aylar[$ayNo],
        "uygun" => $uygun
    ];
}

echo json_encode($sonuc, JSON_UNESCAPED_UNICODE);
?>