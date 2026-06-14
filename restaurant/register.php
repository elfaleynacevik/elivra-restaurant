<?php
session_start();
include("baglanti.php");

$hata = "";
$basari = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $adsoyad = $_POST["adsoyad"];
    $email = $_POST["email"];
    $telefon = $_POST["telefon"];
    $sifre = $_POST["sifre"];

    $kontrol = mysqli_query($baglanti, "SELECT * FROM musteriler WHERE email='$email'");

    if (mysqli_num_rows($kontrol) > 0) {
        $hata = "Bu e-posta adresi zaten kayıtlı.";
    } else {
        $sifreli = password_hash($sifre, PASSWORD_DEFAULT);

        $sql = "INSERT INTO musteriler (adsoyad, email, telefon, sifre)
                VALUES ('$adsoyad', '$email', '$telefon', '$sifreli')";

        if (mysqli_query($baglanti, $sql)) {
            $basari = "Kayıt başarılı. Giriş yapabilirsiniz.";
        } else {
            $hata = "Kayıt oluşturulurken hata oluştu.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol - ELİVRA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

<div class="auth-panel">

    <div class="auth-left">
        <h1>ELİVRA</h1>
        <p>Size özel bir restoran deneyimi için hesabınızı oluşturun.</p>
    </div>

    <div class="auth-right">
        <h2>Kayıt Ol</h2>

        <?php if($hata != "") { ?>
            <div class="auth-error"><?php echo $hata; ?></div>
        <?php } ?>

        <?php if($basari != "") { ?>
            <div class="auth-success"><?php echo $basari; ?></div>
        <?php } ?>

        <form method="POST">
            <label>Ad Soyad</label>
            <input type="text" name="adsoyad" required>

            <label>E-posta</label>
            <input type="email" name="email" required>

            <label>Telefon</label>
            <input type="text" name="telefon" required>

            <label>Şifre</label>
            <input type="password" name="sifre" required>

            <button type="submit">Kayıt Ol</button>
        </form>

        <p class="auth-link">
            Zaten hesabınız var mı?
            <a href="login.php">Giriş Yap</a>
        </p>

        <p class="auth-link">
            <a href="index.php">Ana sayfaya dön</a>
        </p>
    </div>

</div>

</body>
</html>