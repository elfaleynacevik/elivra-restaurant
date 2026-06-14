<?php
session_start();
include("baglanti.php");

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}


if (isset($_GET["sil"])) {
    $sil_id = intval($_GET["sil"]);

    $sil_sorgu = "DELETE FROM rezervasyonlar WHERE id = $sil_id";
    mysqli_query($baglanti, $sil_sorgu);

    header("Location: admin.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["guncelle"])) {

    $id = intval($_POST["id"]);
    $adsoyad = mysqli_real_escape_string($baglanti, $_POST["adsoyad"]);
    $telefon = mysqli_real_escape_string($baglanti, $_POST["telefon"]);
    $tarih = mysqli_real_escape_string($baglanti, $_POST["tarih"]);
    $saat = mysqli_real_escape_string($baglanti, $_POST["saat"]);
    $kisi_sayisi = intval($_POST["kisi_sayisi"]);

    $guncelle_sorgu = "
        UPDATE rezervasyonlar 
        SET 
            adsoyad = '$adsoyad',
            telefon = '$telefon',
            tarih = '$tarih',
            saat = '$saat',
            kisi_sayisi = '$kisi_sayisi'
        WHERE id = $id
    ";

    mysqli_query($baglanti, $guncelle_sorgu);

    header("Location: admin.php");
    exit();
}


$arama = "";

if (isset($_GET["arama"])) {
    $arama = mysqli_real_escape_string($baglanti, $_GET["arama"]);
}

$where = "";

if ($arama != "") {
    $where = "WHERE adsoyad LIKE '%$arama%' OR telefon LIKE '%$arama%' OR tarih LIKE '%$arama%'";
}


$sorgu = "SELECT * FROM rezervasyonlar $where ORDER BY id DESC";
$sonuc = mysqli_query($baglanti, $sorgu);


$toplam_sorgu = mysqli_query($baglanti, "SELECT COUNT(*) AS toplam FROM rezervasyonlar");
$toplam = mysqli_fetch_assoc($toplam_sorgu)["toplam"];

$bugun = date("Y-m-d");

$bugun_sorgu = mysqli_query($baglanti, "SELECT COUNT(*) AS bugun FROM rezervasyonlar WHERE tarih = '$bugun'");
$bugun_sayisi = mysqli_fetch_assoc($bugun_sorgu)["bugun"];

$yaklasan_sorgu = mysqli_query($baglanti, "SELECT COUNT(*) AS yaklasan FROM rezervasyonlar WHERE tarih >= '$bugun'");
$yaklasan = mysqli_fetch_assoc($yaklasan_sorgu)["yaklasan"];


$duzenlenecek = null;

if (isset($_GET["duzenle"])) {
    $duzenle_id = intval($_GET["duzenle"]);

    $duzenle_sorgu = mysqli_query($baglanti, "SELECT * FROM rezervasyonlar WHERE id = $duzenle_id");

    if (mysqli_num_rows($duzenle_sorgu) > 0) {
        $duzenlenecek = mysqli_fetch_assoc($duzenle_sorgu);
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Paneli - ELİVRA</title>
    <link rel="stylesheet" href="style.css?v=1900">
</head>

<body class="admin-body">

<div class="admin-dashboard">

 
<div class="admin-sidebar">

    <div class="admin-brand">
        <h1>ELİVRA</h1>
        <p>ADMIN PANELİ</p>
    </div>

    <div class="admin-menu">
        <a class="active" href="admin.php">Dashboard</a>
        <a href="index.php">Siteye Dön</a>
        <a href="logout.php">Çıkış Yap</a>
    </div>

    <div class="admin-sidebar-note">
        <p>
            “Her rezervasyon, kusursuz bir deneyimin başlangıcıdır.”
        </p>
    </div>

</div>


    
    <div class="admin-main">

        <div class="admin-top">
        

            <a class="admin-logout" href="logout.php">Çıkış Yap</a>
        </div>


        
        <div class="admin-stats">

            <div class="admin-stat-card">
                <span>▣</span>
                <p>Toplam Rezervasyon</p>
                <h2><?php echo $toplam; ?></h2>
            </div>

            <div class="admin-stat-card">
                <span>◉</span>
                <p>Bugünkü Rezervasyon</p>
                <h2><?php echo $bugun_sayisi; ?></h2>
            </div>

            <div class="admin-stat-card">
                <span>◇</span>
                <p>Yaklaşan Rezervasyon</p>
                <h2><?php echo $yaklasan; ?></h2>
            </div>

        </div>


        
        <form class="admin-filter" method="GET">

            <input 
                type="text" 
                name="arama" 
                placeholder="Ad, telefon veya tarih ile ara..."
                value="<?php echo htmlspecialchars($arama); ?>"
            >

            <button type="submit">Filtrele</button>

            <a href="admin.php">Temizle</a>

        </form>


       
        <div class="admin-content-grid">

           
            <div class="admin-table-area">

                <table class="admin-table">
                    <tr>
                        <th>ID</th>
                        <th>Ad Soyad</th>
                        <th>Telefon</th>
                        <th>Tarih</th>
                        <th>Saat</th>
                        <th>Kişi Sayısı</th>
                        <th>İşlem</th>
                    </tr>

                    <?php if (mysqli_num_rows($sonuc) > 0) { ?>

                        <?php while($satir = mysqli_fetch_assoc($sonuc)) { ?>
                            <tr>
                                <td>#<?php echo $satir["id"]; ?></td>
                                <td><?php echo htmlspecialchars($satir["adsoyad"]); ?></td>
                                <td><?php echo htmlspecialchars($satir["telefon"]); ?></td>
                                <td><?php echo htmlspecialchars($satir["tarih"]); ?></td>
                                <td><?php echo htmlspecialchars($satir["saat"]); ?></td>
                                <td><?php echo htmlspecialchars($satir["kisi_sayisi"]); ?></td>

                                <td class="admin-actions">
                                    <a class="edit-btn" href="admin.php?duzenle=<?php echo $satir["id"]; ?>">
                                        Düzenle
                                    </a>

                                    <a 
                                        class="delete-btn" 
                                        href="admin.php?sil=<?php echo $satir["id"]; ?>"
                                        onclick="return confirm('Bu rezervasyonu silmek istediğinize emin misiniz?');"
                                    >
                                        Sil
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="7" class="empty-admin-row">
                                Henüz rezervasyon bulunmamaktadır.
                            </td>
                        </tr>

                    <?php } ?>

                </table>

            </div>


            
            <div class="admin-detail-panel">

                <?php if ($duzenlenecek) { ?>

                    <h2>Rezervasyon Düzenle</h2>
                    <p>#<?php echo $duzenlenecek["id"]; ?> numaralı rezervasyon</p>

                    <form method="POST">

                        <input type="hidden" name="id" value="<?php echo $duzenlenecek["id"]; ?>">

                        <label>Ad Soyad</label>
                        <input 
                            type="text" 
                            name="adsoyad" 
                            value="<?php echo htmlspecialchars($duzenlenecek["adsoyad"]); ?>" 
                            required
                        >

                        <label>Telefon</label>
                        <input 
                            type="text" 
                            name="telefon" 
                            value="<?php echo htmlspecialchars($duzenlenecek["telefon"]); ?>" 
                            required
                        >

                        <label>Tarih</label>
                        <input 
                            type="date" 
                            name="tarih" 
                            value="<?php echo htmlspecialchars($duzenlenecek["tarih"]); ?>" 
                            required
                        >

                        <label>Saat</label>
                        <input 
                            type="time" 
                            name="saat" 
                            value="<?php echo htmlspecialchars($duzenlenecek["saat"]); ?>" 
                            required
                        >

                        <label>Kişi Sayısı</label>
                        <input 
                            type="number" 
                            name="kisi_sayisi" 
                            min="1" 
                            max="20" 
                            value="<?php echo htmlspecialchars($duzenlenecek["kisi_sayisi"]); ?>" 
                            required
                        >

                        <button type="submit" name="guncelle">
                            Güncelle
                        </button>

                        <a href="admin.php">İptal Et</a>

                    </form>

                <?php } else { ?>

                    <h2>Rezervasyon Detayı</h2>

                    <p>
                        Düzenlemek istediğiniz rezervasyonun yanında bulunan 
                        <b>Düzenle</b> butonuna tıklayın.
                    </p>

                    <div class="admin-detail-empty">
                        <span>◎</span>
                        <p>Seçili rezervasyon yok.</p>
                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

</div>

</body>
</html>