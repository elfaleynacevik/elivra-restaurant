<?php
session_start();
include("baglanti.php");

$hata = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $giris_tipi = mysqli_real_escape_string($baglanti, $_POST["giris_tipi"]);

    if ($giris_tipi == "admin") {

        $kullanici = mysqli_real_escape_string($baglanti, $_POST["admin_kullanici"]);
        $sifre = $_POST["admin_sifre"]; 

        if ($kullanici == "admin" && $sifre == "1234") {
            $_SESSION["admin"] = true;
            header("Location: admin.php");
            exit();
        } else {
            $hata = "Admin kullanıcı adı veya şifre hatalı.";
        }
    }

    if ($giris_tipi == "musteri") {

        $email = mysqli_real_escape_string($baglanti, $_POST["email"]);
        $sifre = $_POST["sifre"]; 

        $sorgu = "SELECT * FROM musteriler WHERE email='$email'";
        $sonuc = mysqli_query($baglanti, $sorgu);

        if (mysqli_num_rows($sonuc) > 0) {

            $musteri = mysqli_fetch_assoc($sonuc);

            if (password_verify($sifre, $musteri["sifre"])) {

                $_SESSION["kullanici_id"] = $musteri["id"];
                $_SESSION["adsoyad"] = $musteri["adsoyad"];
                $_SESSION["email"] = $musteri["email"];

                if (isset($musteri["telefon"])) {
                    $_SESSION["telefon"] = $musteri["telefon"];
                } else {
                    $_SESSION["telefon"] = "";
                }

                $_SESSION["musteri_id"] = $musteri["id"];
                $_SESSION["musteri_adsoyad"] = $musteri["adsoyad"];

                header("Location: profile.php");
                exit();

            } else {
                $hata = "Şifre hatalı.";
            }

        } else {
            $hata = "Bu e-posta ile kayıtlı kullanıcı bulunamadı.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap - ELİVRA</title>
    <link rel="stylesheet" href="style.css?v=1500">
</head>

<body class="auth-body">

<div class="auth-panel">

    <div class="auth-left">
        <h1>ELİVRA</h1>
        <p>
            Hesabınıza giriş yaparak rezervasyon oluşturabilir,
            profilinizden işlemlerinizi takip edebilirsiniz.
        </p>
    </div>

    <div class="auth-right">

        <h2>Giriş Yap</h2>

        <?php if($hata != "") { ?>
            <div class="auth-error"><?php echo $hata; ?></div>
        <?php } ?>

        <div class="login-tabs">
            <button type="button" onclick="musteriFormGoster()">Müşteri Girişi</button>
            <button type="button" onclick="adminFormGoster()">Admin Girişi</button>
        </div>

        <form method="POST" id="musteriForm" class="login-form">
            <input type="hidden" name="giris_tipi" value="musteri">

            <label>E-posta</label>
            <input type="email" name="email" required>

            <label>Şifre</label>
            <input type="password" name="sifre" required>

            <button type="submit">Müşteri Girişi Yap</button>

            <p class="auth-link">
                Hesabınız yok mu?
                <a href="register.php">Kayıt Ol</a>
            </p>
        </form>

        <form method="POST" id="adminForm" class="login-form" style="display:none;">
            <input type="hidden" name="giris_tipi" value="admin">

            <label>Admin Kullanıcı Adı</label>
            <input type="text" name="admin_kullanici" required>

            <label>Admin Şifre</label>
            <input type="password" name="admin_sifre" required>

            <button type="submit">Admin Paneline Giriş</button>
        </form>

        <p class="auth-link">
            <a href="index.php">Ana sayfaya dön</a>
        </p>

    </div>

</div>

<script>
function musteriFormGoster() {
    document.getElementById("musteriForm").style.display = "block";
    document.getElementById("adminForm").style.display = "none";
}

function adminFormGoster() {
    document.getElementById("musteriForm").style.display = "none";
    document.getElementById("adminForm").style.display = "block";
}
</script>

</body>
</html>