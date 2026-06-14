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

$rezervasyon_id = isset($_POST["rezervasyon_id"]) ? intval($_POST["rezervasyon_id"]) : 0;
$tarih = isset($_POST["tarih"]) ? mysqli_real_escape_string($baglanti, $_POST["tarih"]) : "";
$saat = isset($_POST["saat"]) ? mysqli_real_escape_string($baglanti, $_POST["saat"]) : "";
$kisi_sayisi = isset($_POST["kisi_sayisi"]) ? intval($_POST["kisi_sayisi"]) : 0;

if ($rezervasyon_id <= 0 || $tarih == "" || $saat == "" || $kisi_sayisi <= 0) {
    header("Location: profile.php?guncelleme=hata");
    exit();
}


$kontrol_sorgu = "
    SELECT *
    FROM rezervasyonlar
    WHERE id = '$rezervasyon_id'
    AND musteri_id = '$musteri_id'
    LIMIT 1
";

$kontrol_sonuc = mysqli_query($baglanti, $kontrol_sorgu);

if (!$kontrol_sonuc || mysqli_num_rows($kontrol_sonuc) == 0) {
    header("Location: profile.php?guncelleme=hata");
    exit();
}


$masa_sorgu = "
    SELECT *
    FROM masalar
    WHERE kapasite >= '$kisi_sayisi'
    AND aktif = 1
    AND id NOT IN (
        SELECT masa_id
        FROM rezervasyonlar
        WHERE tarih = '$tarih'
        AND saat = '$saat'
        AND id != '$rezervasyon_id'
        AND masa_id IS NOT NULL
    )
    ORDER BY kapasite ASC, id ASC
    LIMIT 1
";

$masa_sonuc = mysqli_query($baglanti, $masa_sorgu);

if (!$masa_sonuc || mysqli_num_rows($masa_sonuc) == 0) {
    header("Location: profile.php?guncelleme=masa_yok");
    exit();
}

$masa = mysqli_fetch_assoc($masa_sonuc);
$masa_id = intval($masa["id"]);


$guncelle_sorgu = "
    UPDATE rezervasyonlar
    SET 
        tarih = '$tarih',
        saat = '$saat',
        kisi_sayisi = '$kisi_sayisi',
        masa_id = '$masa_id'
    WHERE id = '$rezervasyon_id'
    AND musteri_id = '$musteri_id'
";

if (mysqli_query($baglanti, $guncelle_sorgu)) {
    header("Location: profile.php?guncelleme=ok");
    exit();
} else {
    header("Location: profile.php?guncelleme=hata");
    exit();
}
?>