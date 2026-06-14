<?php
session_start();
include("baglanti.php");


if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}
$id = intval($_GET["id"]);


if (isset($_SESSION["admin"])) {
   
    mysqli_query($baglanti, "DELETE FROM rezervasyonlar WHERE id='$id'");
    header("Location: admin.php?silme=basarili");
    exit();

} elseif (isset($_SESSION["musteri_id"]) || isset($_SESSION["kullanici_id"])) {
   
    $musteri_id = isset($_SESSION["musteri_id"]) ? intval($_SESSION["musteri_id"]) : intval($_SESSION["kullanici_id"]);
    
    
    $kontrol_sorgu = mysqli_query($baglanti, "SELECT id FROM rezervasyonlar WHERE id='$id' AND musteri_id='$musteri_id' LIMIT 1");
    
    if (mysqli_num_rows($kontrol_sorgu) > 0) {
        mysqli_query($baglanti, "DELETE FROM rezervasyonlar WHERE id='$id' AND musteri_id='$musteri_id'");
        header("Location: profile.php?silme=ok");
        exit();
    } else {
       
        echo "<script>alert('Bu işlem için yetkiniz yok!'); window.location.href='profile.php';</script>";
        exit();
    }
} else {
   
    header("Location: login.php");
    exit();
}
?>