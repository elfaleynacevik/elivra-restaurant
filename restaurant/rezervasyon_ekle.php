<?php
session_start();
include("baglanti.php");

require 'Exception.php';
require 'PHPMailer.php';
require 'SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


$musteri_id = isset($_SESSION["musteri_id"]) ? intval($_SESSION["musteri_id"]) : intval($_SESSION["kullanici_id"]);
$adsoyad = isset($_SESSION["adsoyad"]) ? $_SESSION["adsoyad"] : (isset($_SESSION["musteri_adsoyad"]) ? $_SESSION["musteri_adsoyad"] : "Misafir");
$email = isset($_SESSION["email"]) ? $_SESSION["email"] : "";
$telefon = isset($_SESSION["telefon"]) ? $_SESSION["telefon"] : "";

$tarih = mysqli_real_escape_string($baglanti, $_POST["tarih"]);
$saat = mysqli_real_escape_string($baglanti, $_POST["saat"]);
$kisi = intval($_POST["kisi"]);
$rez_not = isset($_POST["rez_not"]) ? mysqli_real_escape_string($baglanti, $_POST["rez_not"]) : "";


/* UYGUN MASA BUL */
$masa_sorgu = "
    SELECT id, masa_no
    FROM masalar
    WHERE kapasite >= '$kisi'
    AND aktif = 1
    AND id NOT IN (
        SELECT masa_id
        FROM rezervasyonlar
        WHERE tarih = '$tarih'
        AND saat = '$saat'
        AND masa_id IS NOT NULL
    )
    ORDER BY kapasite ASC, id ASC
    LIMIT 1
";

$masa_sonuc = mysqli_query($baglanti, $masa_sorgu);

if (!$masa_sonuc || mysqli_num_rows($masa_sonuc) == 0) {
    header("Location: reservation.php?durum=masa_yok");
    exit();
}

$masa = mysqli_fetch_assoc($masa_sonuc);
$masa_id = intval($masa["id"]);
$masa_no = $masa["masa_no"];


$sql = "INSERT INTO rezervasyonlar (adsoyad, telefon, tarih, saat, kisi_sayisi, musteri_id, masa_id, rez_not) 
        VALUES ('$adsoyad', '$telefon', '$tarih', '$saat', '$kisi', '$musteri_id', '$masa_id', '$rez_not')";

if (mysqli_query($baglanti, $sql)) {
    if (!empty($email)) { 
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'elfaleynaa05@gmail.com'; 
            $mail->Password   = 'nnrfovcqgjwllqal';            
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8'; 

            $mail->setFrom('elfaleynaa05@gmail.com', 'ELİVRA RESTAURANT'); 
            $mail->addAddress($email, $adsoyad);                                      
            $mail->isHTML(true);
            $mail->Subject = 'Rezervasyon Talebiniz Onaylandı - ELİVRA';
            
            
            $mail->Body    = "
                <div style='background: #0d0d0d; color: #ffffff; padding: 40px; font-family: sans-serif; max-width: 550px; margin: 0 auto; border-radius: 8px; border: 1px solid #c79a43;'>
                    <div style='text-align: center; border-bottom: 1px solid rgba(199, 154, 67, 0.3); padding-bottom: 20px; margin-bottom: 30px;'>
                        <h1 style='color: #c79a43; font-weight: 300; letter-spacing: 4px; margin: 0; font-size: 28px;'>ELİVRA</h1>
                    </div>
                    <p style='font-size: 16px; color: #e5e5e5;'>Sayın <strong style='color: #c79a43;'>$adsoyad</strong>,</p>
                    <p style='font-size: 14px; color: #ccc;'>Rezervasyon talebiniz başarıyla onaylanmıştır. Detaylar aşağıdadır:</p>
                    <div style='background: rgba(199, 154, 67, 0.05); border-left: 3px solid #c79a43; padding: 20px; margin: 30px 0;'>
                        <p><strong>Masa Bilgisi:</strong> $masa_no</p>
                        <p><strong>Tarih:</strong> $tarih</p>
                        <p><strong>Saat:</strong> $saat</p>
                        <p><strong>Kişi Sayısı:</strong> $kisi Kişi</p>
                        " . (!empty($rez_not) ? "<p style='margin-top:15px; border-top:1px solid #c79a43; padding-top:10px;'><strong>Notunuz:</strong> $rez_not</p>" : "") . "
                    </div>
                    <p style='text-align: center; color: #c79a43; font-size: 13px;'>ELİVRA Restaurant Ekibi</p>
                </div>
            ";
            $mail->send();
        } catch (Exception $e) { }
    }
    header("Location: profile.php?rezervasyon=ok&durum=basarili");
    exit();
}
?>