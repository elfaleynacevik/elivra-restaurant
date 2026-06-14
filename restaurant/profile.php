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

$adsoyad = isset($_SESSION["adsoyad"])
    ? $_SESSION["adsoyad"]
    : (isset($_SESSION["musteri_adsoyad"]) ? $_SESSION["musteri_adsoyad"] : "Misafir");

$email = isset($_SESSION["email"]) ? $_SESSION["email"] : "E-posta bilgisi yok";
$telefon = isset($_SESSION["telefon"]) ? $_SESSION["telefon"] : "Telefon bilgisi yok";


$musteri_sorgu = mysqli_query($baglanti, "SELECT * FROM musteriler WHERE id = '$musteri_id' LIMIT 1");

if ($musteri_sorgu && mysqli_num_rows($musteri_sorgu) > 0) {
    $musteri_bilgi = mysqli_fetch_assoc($musteri_sorgu);

    if (isset($musteri_bilgi["adsoyad"]) && $musteri_bilgi["adsoyad"] != "") {
        $adsoyad = $musteri_bilgi["adsoyad"];
    }

    if (isset($musteri_bilgi["email"]) && $musteri_bilgi["email"] != "") {
        $email = $musteri_bilgi["email"];
    }

    if (isset($musteri_bilgi["telefon"]) && $musteri_bilgi["telefon"] != "") {
        $telefon = $musteri_bilgi["telefon"];
    }
}

$basHarf = strtoupper(mb_substr($adsoyad, 0, 1, "UTF-8"));


$rezervasyon_sorgu = "
    SELECT 
        rezervasyonlar.*,
        masalar.masa_no
    FROM rezervasyonlar
    LEFT JOIN masalar ON rezervasyonlar.masa_id = masalar.id
    WHERE rezervasyonlar.musteri_id = '$musteri_id'
    ORDER BY rezervasyonlar.id DESC
    LIMIT 1
";

$rezervasyon_sonuc = mysqli_query($baglanti, $rezervasyon_sorgu);
$rezervasyon = null;

if ($rezervasyon_sonuc && mysqli_num_rows($rezervasyon_sonuc) > 0) {
    $rezervasyon = mysqli_fetch_assoc($rezervasyon_sonuc);
}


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

$rezTarihKisa = "";
$rezTarihUzun = "";

if ($rezervasyon) {
    $tarihParcala = explode("-", $rezervasyon["tarih"]);

    if (count($tarihParcala) == 3) {
        $yil = $tarihParcala[0];
        $ay = $tarihParcala[1];
        $gun = $tarihParcala[2];

        $rezTarihKisa = intval($gun) . " " . $aylar[$ay];
        $rezTarihUzun = intval($gun) . " " . $aylar[$ay] . " " . $yil;
    } else {
        $rezTarihKisa = $rezervasyon["tarih"];
        $rezTarihUzun = $rezervasyon["tarih"];
    }
}


$favori_sorgu = "
    SELECT *
    FROM favoriler
    WHERE musteri_id = '$musteri_id'
    ORDER BY id DESC
";

$favori_sonuc = mysqli_query($baglanti, $favori_sorgu);


$ozel_gun_sorgu = "
    SELECT *
    FROM ozel_gunler
    WHERE musteri_id = '$musteri_id'
    ORDER BY tarih ASC
";

$ozel_gun_sonuc = mysqli_query($baglanti, $ozel_gun_sorgu);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Profilim - ELİVRA</title>
    <link rel="stylesheet" href="style.css?v=3400">
</head>

<body class="profile-body">

    <?php if (isset($_GET['rezervasyon']) && $_GET['rezervasyon'] == 'ok') { ?>
        <div id="successToast" style="
            position: fixed;
            top: -100px;
            right: 20px;
            background: #111111;
            color: #ffffff;
            border: 1px solid #c79a43;
            padding: 15px 25px;
            border-radius: 4px;
            box-shadow: 0 4px 20px rgba(199, 154, 67, 0.3);
            z-index: 99999;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            opacity: 0;
        ">
            <div style="background: rgba(199, 154, 67, 0.1); border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 1px solid #c79a43;">
                <span style="color: #c79a43; font-size: 16px; font-weight: bold;">✓</span>
            </div>
            <div>
                <strong style="color: #c79a43; display: block; margin-bottom: 2px; font-size: 14px; letter-spacing: 0.5px;">Rezervasyon Başarılı!</strong>
                <span style="font-size: 12px; color: #cccccc;">Onay mailiniz gönderildi ve masanız ayrıldı.</span>
            </div>
        </div>
    <?php } ?>

    <?php if (isset($_GET['guncelleme']) && $_GET['guncelleme'] == 'ok') { ?>
        <div id="successToast" style="
            position: fixed;
            top: -100px;
            right: 20px;
            background: #111111;
            color: #ffffff;
            border: 1px solid #c79a43;
            padding: 15px 25px;
            border-radius: 4px;
            box-shadow: 0 4px 20px rgba(199, 154, 67, 0.3);
            z-index: 99999;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            opacity: 0;
        ">
            <div style="background: rgba(199, 154, 67, 0.1); border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 1px solid #c79a43;">
                <span style="color: #c79a43; font-size: 16px; font-weight: bold;">✓</span>
            </div>
            <div>
                <strong style="color: #c79a43; display: block; margin-bottom: 2px; font-size: 14px; letter-spacing: 0.5px;">Rezervasyon Güncellendi!</strong>
                <span style="font-size: 12px; color: #cccccc;">Değişiklikleriniz başarıyla kaydedildi.</span>
            </div>
        </div>
    <?php } ?>

    <?php if (isset($_GET['guncelleme']) && $_GET['guncelleme'] == 'masa_yok') { ?>
        <div id="successToast" style="
            position: fixed;
            top: -100px;
            right: 20px;
            background: #111111;
            color: #ffffff;
            border: 1px solid #c79a43;
            padding: 15px 25px;
            border-radius: 4px;
            box-shadow: 0 4px 20px rgba(199, 154, 67, 0.3);
            z-index: 99999;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            opacity: 0;
        ">
            <div style="background: rgba(199, 154, 67, 0.1); border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 1px solid #c79a43;">
                <span style="color: #c79a43; font-size: 16px; font-weight: bold;">!</span>
            </div>
            <div>
                <strong style="color: #c79a43; display: block; margin-bottom: 2px; font-size: 14px; letter-spacing: 0.5px;">Uygun Masa Yok</strong>
                <span style="font-size: 12px; color: #cccccc;">Seçtiğiniz tarih, saat ve kişi sayısı için uygun masa bulunamadı.</span>
            </div>
        </div>
    <?php } ?>

    <?php if (isset($_GET['profil']) && $_GET['profil'] == 'ok') { ?>
        <div id="successToast" style="
            position: fixed;
            top: -100px;
            right: 20px;
            background: #111111;
            color: #ffffff;
            border: 1px solid #c79a43;
            padding: 15px 25px;
            border-radius: 4px;
            box-shadow: 0 4px 20px rgba(199, 154, 67, 0.3);
            z-index: 99999;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            opacity: 0;
        ">
            <div style="background: rgba(199, 154, 67, 0.1); border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 1px solid #c79a43;">
                <span style="color: #c79a43; font-size: 16px; font-weight: bold;">✓</span>
            </div>
            <div>
                <strong style="color: #c79a43; display: block; margin-bottom: 2px; font-size: 14px; letter-spacing: 0.5px;">Profil Güncellendi!</strong>
                <span style="font-size: 12px; color: #cccccc;">Bilgileriniz başarıyla kaydedildi.</span>
            </div>
        </div>
    <?php } ?>

    <?php if (isset($_GET['ozelgun']) && $_GET['ozelgun'] == 'ok') { ?>
        <div id="successToast" style="
            position: fixed;
            top: -100px;
            right: 20px;
            background: #111111;
            color: #ffffff;
            border: 1px solid #c79a43;
            padding: 15px 25px;
            border-radius: 4px;
            box-shadow: 0 4px 20px rgba(199, 154, 67, 0.3);
            z-index: 99999;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            opacity: 0;
        ">
            <div style="background: rgba(199, 154, 67, 0.1); border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 1px solid #c79a43;">
                <span style="color: #c79a43; font-size: 16px; font-weight: bold;">✓</span>
            </div>
            <div>
                <strong style="color: #c79a43; display: block; margin-bottom: 2px; font-size: 14px; letter-spacing: 0.5px;">Özel Gün Eklendi!</strong>
                <span style="font-size: 12px; color: #cccccc;">Özel gününüz başarıyla kaydedildi.</span>
            </div>
        </div>
    <?php } ?>

    <?php if (isset($_GET['ozelgun']) && $_GET['ozelgun'] == 'silindi') { ?>
        <div id="successToast" style="
            position: fixed;
            top: -100px;
            right: 20px;
            background: #111111;
            color: #ffffff;
            border: 1px solid #c79a43;
            padding: 15px 25px;
            border-radius: 4px;
            box-shadow: 0 4px 20px rgba(199, 154, 67, 0.3);
            z-index: 99999;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            opacity: 0;
        ">
            <div style="background: rgba(199, 154, 67, 0.1); border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 1px solid #c79a43;">
                <span style="color: #c79a43; font-size: 16px; font-weight: bold;">✓</span>
            </div>
            <div>
                <strong style="color: #c79a43; display: block; margin-bottom: 2px; font-size: 14px; letter-spacing: 0.5px;">Özel Gün Silindi!</strong>
                <span style="font-size: 12px; color: #cccccc;">Seçtiğiniz özel gün kaldırıldı.</span>
            </div>
        </div>
    <?php } ?>

    <div class="profile-top">

        <div class="profile-logo" onclick="window.location.href='index.php'">
            ELİVRA
        </div>

        <div class="profile-nav">

            <div class="profile-user-icon" onclick="profileDropdownAcKapat()">
                <?php echo htmlspecialchars($basHarf); ?>
            </div>

            <div class="profile-dropdown" id="profileDropdown">
                <button onclick="window.location.href='logout.php'">
                    Çıkış Yap
                </button>
            </div>

            <div class="profile-menu-icon" onclick="profileSideMenuAcKapat()">
                =
            </div>

            <div class="profile-side-menu" id="profileSideMenu">
                <button onclick="window.location.href='index.php?panel=menuDetail&return=profile'">Menü</button>
                <button onclick="window.location.href='index.php?panel=about&return=profile'">Hakkımızda</button>
            </div>

        </div>

    </div>


    <div class="profile-hero-new">

        <div class="profile-hero-overlay"></div>

        <div class="profile-hero-content">

            <p class="profile-welcome-small">HOŞ GELDİNİZ</p>

            <h1>Merhaba, <?php echo htmlspecialchars($adsoyad); ?></h1>

            <p>
                Rezervasyonlarınızı kolayca yönetin, favori lezzetlerinizi takip edin
                ve özel günlerinizi planlayın.
            </p>

            <button class="new-reservation-main" onclick="window.location.href='reservation.php?from=profile'">
                Yeni Rezervasyon
            </button>

        </div>

    </div>


    <div class="profile-dashboard simple-dashboard">

       
        <div class="profile-card profile-main-card">

            <div class="profile-card-title">
                <span>♡</span>
                <h2>Favori Lezzetlerim</h2>
            </div>

            <p class="profile-card-desc">
                Beğendiğiniz lezzetleri burada görüntüleyebilir ve istediğiniz zaman silebilirsiniz.
            </p>

            <button class="profile-link-btn" type="button" onclick="kartAc('favoriDetay')">
                Favorileri Gör →
            </button>

            <div class="profile-card-detail" id="favoriDetay">

                <div class="favorite-list" id="profilFavoriListesi">

                    <?php if ($favori_sonuc && mysqli_num_rows($favori_sonuc) > 0) { ?>

                        <?php while ($favori = mysqli_fetch_assoc($favori_sonuc)) { ?>

                            <div class="favorite-item">

                                <div>
                                    <span><?php echo htmlspecialchars($favori["yemek_adi"]); ?></span>

                                    <?php if (!empty($favori["kategori"])) { ?>
                                        <small><?php echo htmlspecialchars($favori["kategori"]); ?></small>
                                    <?php } ?>
                                </div>

                                <button 
                                    type="button" 
                                    onclick="favoriSilGercek(<?php echo intval($favori['id']); ?>, this)"
                                >
                                    Sil
                                </button>

                            </div>

                        <?php } ?>

                    <?php } else { ?>

                        <p class="profile-card-desc">
                            Henüz favori lezzet eklemediniz.
                        </p>

                    <?php } ?>

                </div>

            </div>

        </div>


      
        <div class="profile-card profile-main-card">

            <div class="profile-card-title">
                <span>▣</span>
                <h2>Rezervasyonlarım</h2>
            </div>

            <?php if ($rezervasyon) { ?>

                <div class="reservation-mini">

                    <div>
                        <strong><?php echo htmlspecialchars($rezTarihKisa); ?></strong>

                        <p>
                            <?php echo htmlspecialchars($rezervasyon["saat"]); ?> /
                            <?php echo htmlspecialchars($rezervasyon["kisi_sayisi"]); ?> Kişi
                        </p>
                    </div>

                    <span>
                        <?php
                        if (!empty($rezervasyon["masa_no"])) {
                            echo htmlspecialchars($rezervasyon["masa_no"]);
                        } else {
                            echo "Masa atanmadı";
                        }
                        ?>
                    </span>

                </div>

                <div class="reservation-actions">
                    <button type="button" onclick="kartAc('rezDetay')">Detay</button>

                    <button type="button" onclick="kartAc('rezDuzenle')">Düzenle</button>

                    <button
                        type="button"
                        class="delete-small-btn"
                        onclick="rezervasyonSilGit(<?php echo intval($rezervasyon['id']); ?>)"
                    >
                        Sil
                    </button>
                </div>

                <div class="profile-card-detail" id="rezDetay">
                    <p><b>Tarih:</b> <?php echo htmlspecialchars($rezTarihUzun); ?></p>
                    <p><b>Saat:</b> <?php echo htmlspecialchars($rezervasyon["saat"]); ?></p>
                    <p><b>Kişi Sayısı:</b> <?php echo htmlspecialchars($rezervasyon["kisi_sayisi"]); ?> kişi</p>

                    <p>
                        <b>Masa:</b>
                        <?php
                        if (!empty($rezervasyon["masa_no"])) {
                            echo htmlspecialchars($rezervasyon["masa_no"]);
                        } else {
                            echo "Masa atanmadı";
                        }
                        ?>
                    </p>
                </div>

                <div class="profile-card-detail" id="rezDuzenle">

                    <form action="rezervasyon_guncelle.php" method="POST">

                        <input 
                            type="hidden" 
                            name="rezervasyon_id" 
                            value="<?php echo intval($rezervasyon['id']); ?>"
                        >

                        <label>Tarih</label>
                        <input 
                            type="date" 
                            name="tarih"
                            value="<?php echo htmlspecialchars($rezervasyon["tarih"]); ?>"
                            required
                        >

                        <label>Saat</label>
                        <input 
                            type="time" 
                            name="saat"
                            value="<?php echo htmlspecialchars($rezervasyon["saat"]); ?>"
                            required
                        >

                        <label>Kişi Sayısı</label>
                        <input
                            type="number"
                            name="kisi_sayisi"
                            min="1"
                            max="10"
                            value="<?php echo htmlspecialchars($rezervasyon["kisi_sayisi"]); ?>"
                            required
                        >

                        <button type="submit" class="save-small-btn">
                            Değişiklikleri Kaydet
                        </button>

                    </form>

                </div>

            <?php } else { ?>

                <p class="profile-card-desc">
                    Henüz oluşturulmuş rezervasyonunuz bulunmamaktadır.
                </p>

                <button
                    class="profile-link-btn"
                    type="button"
                    onclick="window.location.href='reservation.php?from=profile'"
                >
                    Yeni Rezervasyon Oluştur →
                </button>

            <?php } ?>

        </div>


        
        <div class="profile-card profile-main-card">

            <div class="profile-card-title">
                <span>🎁</span>
                <h2>Özel Günler</h2>
            </div>

            <p class="profile-card-desc">
                Doğum günü, yıl dönümü gibi özel tarihleri kaydedip hızlı rezervasyon oluşturabilirsiniz.
            </p>

            <button class="profile-link-btn" type="button" onclick="kartAc('ozelGunForm')">
                Özel Gün Ekle →
            </button>

            <div class="profile-card-detail" id="ozelGunForm">

                <form action="ozel_gun_ekle.php" method="POST">

                    <label>Başlık</label>
                    <input 
                        type="text" 
                        name="baslik"
                        id="ozelGunBaslik" 
                        placeholder="Örn: Elif'in Doğum Günü"
                        required
                    >

                    <label>Tarih</label>
                    <input 
                        type="date" 
                        name="tarih"
                        id="ozelGunTarih"
                        required
                    >

                    <button type="submit" class="save-small-btn">
                        Kaydet
                    </button>

                </form>

            </div>

            <div class="special-day-list" id="ozelGunListesi">

                <?php if ($ozel_gun_sonuc && mysqli_num_rows($ozel_gun_sonuc) > 0) { ?>

                    <?php while ($ozel_gun = mysqli_fetch_assoc($ozel_gun_sonuc)) { ?>

                        <?php
                            $ozelTarihParcala = explode("-", $ozel_gun["tarih"]);
                            $ozelTarihGoster = $ozel_gun["tarih"];

                            if (count($ozelTarihParcala) == 3) {
                                $ozelGun = intval($ozelTarihParcala[2]);
                                $ozelAy = $ozelTarihParcala[1];

                                if (isset($aylar[$ozelAy])) {
                                    $ozelTarihGoster = $ozelGun . " " . $aylar[$ozelAy];
                                }
                            }
                        ?>

                        <div class="special-day-row">

                            <div>
                                <strong><?php echo htmlspecialchars($ozel_gun["baslik"]); ?></strong>
                                <p><?php echo htmlspecialchars($ozelTarihGoster); ?></p>
                            </div>

                            <div class="special-actions">

                                <button type="button" onclick="window.location.href='reservation.php?from=profile'">
                                    Hızlı Rezervasyon
                                </button>

                                <button 
                                    type="button" 
                                    class="delete-small-btn" 
                                    onclick="ozelGunSilGit(<?php echo intval($ozel_gun['id']); ?>)"
                                >
                                    Sil
                                </button>

                            </div>

                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <p class="profile-card-desc">
                        Henüz özel gün eklemediniz.
                    </p>

                <?php } ?>

            </div>

        </div>


       
        <div class="profile-card profile-bottom-card">

            <div class="profile-card-title">
                <span>◎</span>
                <h2>Bilgilerim</h2>
            </div>

            <div class="profile-info-row">
                <span>Ad Soyad</span>
                <strong><?php echo htmlspecialchars($adsoyad); ?></strong>
            </div>

            <div class="profile-info-row">
                <span>E-posta</span>
                <strong><?php echo htmlspecialchars($email); ?></strong>
            </div>

            <div class="profile-info-row">
                <span>Telefon</span>
                <strong><?php echo htmlspecialchars($telefon); ?></strong>
            </div>

            <button class="profile-link-btn" type="button" onclick="kartAc('profilDuzenle')">
                Profili Düzenle →
            </button>

            <div class="profile-card-detail" id="profilDuzenle">

                <form action="profil_guncelle.php" method="POST">

                    <label>Ad Soyad</label>
                    <input 
                        type="text" 
                        name="adsoyad"
                        value="<?php echo htmlspecialchars($adsoyad); ?>"
                        required
                    >

                    <label>E-posta</label>
                    <input 
                        type="email" 
                        name="email"
                        value="<?php echo htmlspecialchars($email); ?>"
                        required
                    >

                    <label>Telefon</label>
                    <input 
                        type="text" 
                        name="telefon"
                        value="<?php echo htmlspecialchars($telefon); ?>"
                        required
                    >

                    <button type="submit" class="save-small-btn">
                        Bilgileri Kaydet
                    </button>

                </form>

            </div>

        </div>


        <div class="profile-card profile-bottom-card contact-profile-card">

            <div class="profile-card-title">
                <span>☎</span>
                <h2>İletişim</h2>
            </div>

            <p>
                ELİVRA ekibine ulaşmak için iletişim bilgilerini görüntüleyebilirsiniz.
            </p>

            <button class="profile-link-btn" type="button" onclick="kartAc('iletisimDetay')">
                İletişim Bilgileri →
            </button>

            <div class="profile-card-detail" id="iletisimDetay">
                <p><b>Telefon:</b> +90 555 555 55 55</p>
                <p><b>E-posta:</b> info@elivra.com</p>
                <p><b>Adres:</b> İstanbul / Beyoğlu</p>
            </div>

        </div>

    </div>


    <div class="profile-footer">

        <div class="profile-footer-logo">
            ELİVRA
        </div>

        <div class="profile-footer-policy">
            <span>KVKK</span>
            <span>Gizlilik Politikası</span>
            <span>Kullanım Koşulları</span>
        </div>

    </div>


<script>
function profileDropdownAcKapat() {
    const dropdown = document.getElementById("profileDropdown");
    const menu = document.getElementById("profileSideMenu");

    menu.style.display = "none";

    if (dropdown.style.display === "block") {
        dropdown.style.display = "none";
    } else {
        dropdown.style.display = "block";
    }
}

function profileSideMenuAcKapat() {
    const menu = document.getElementById("profileSideMenu");
    const dropdown = document.getElementById("profileDropdown");

    dropdown.style.display = "none";

    if (menu.style.display === "block") {
        menu.style.display = "none";
    } else {
        menu.style.display = "block";
    }
}


function kartAc(id) {
    const detaylar = document.querySelectorAll(".profile-card-detail");
    const kartlar = document.querySelectorAll(".profile-card");

    detaylar.forEach(function(detay) {
        if (detay.id !== id) {
            detay.style.display = "none";
        }
    });

    kartlar.forEach(function(kart) {
        kart.classList.remove("active-card");
    });

    const secilen = document.getElementById(id);
    const secilenKart = secilen.closest(".profile-card");

    if (secilen.style.display === "block") {
        secilen.style.display = "none";
        secilenKart.classList.remove("active-card");
    } else {
        secilen.style.display = "block";
        secilenKart.classList.add("active-card");
    }
}


function ozelGunSilGit(id) {
    const onay = confirm("Bu özel günü silmek istediğinize emin misiniz?");

    if (onay) {
        window.location.href = "ozel_gun_sil.php?id=" + id;
    }
}


function favoriSilGercek(id, button) {
    const onay = confirm("Bu favoriyi silmek istediğinize emin misiniz?");

    if (!onay) {
        return;
    }

    const formData = new FormData();
    formData.append("id", id);

    fetch("favori_sil.php", {
        method: "POST",
        body: formData
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if (data.durum === "silindi") {
            const favori = button.closest(".favorite-item");

            if (favori) {
                favori.remove();
            }

            const liste = document.getElementById("profilFavoriListesi");

            if (liste && liste.querySelectorAll(".favorite-item").length === 0) {
                liste.innerHTML = `
                    <p class="profile-card-desc">
                        Henüz favori lezzet eklemediniz.
                    </p>
                `;
            }
        } else {
            alert("Favori silinemedi.");
        }
    })
    .catch(function(error) {
        console.log("Favori silme hatası:", error);
    });
}


function rezervasyonSilGit(id) {
    const onay = confirm("Bu rezervasyonu silmek istediğinize emin misiniz?");

    if (onay) {
        window.location.href = "rezervasyon_sil.php?id=" + id;
    }
}


window.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('successToast');
    if (toast) {
        setTimeout(() => {
            toast.style.top = '20px';
            toast.style.opacity = '1';
        }, 300);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.top = '-100px';
            setTimeout(() => {
                toast.remove();

                const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
                window.history.replaceState({path: cleanUrl}, '', cleanUrl);
            }, 600);
        }, 4000);
    }
});

const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('durum') === 'basarili') {
    console.log("Rezervasyon başarıyla alındı ve profil sayfasına yönlendirildi.");
}
</script>

</body>
</html>