<?php
$sayfa = isset($_GET["sayfa"]) ? $_GET["sayfa"] : "gizlilik";

$baslik = "";
$altBaslik = "";
$icerik = "";

if ($sayfa == "gizlilik") {

    $baslik = "Gizlilik Politikası";
    $altBaslik = "Kişisel bilgilerinizin güvenliği ve kullanım esasları";

    $icerik = '
        <p>
            ELİVRA Restaurant olarak misafirlerimizin gizliliğine önem veriyoruz.
            Web sitemiz üzerinden yapılan rezervasyon işlemlerinde paylaşılan bilgiler,
            yalnızca hizmetin doğru ve güvenli şekilde sunulması amacıyla kullanılır.
        </p>

        <h2>Toplanan Bilgiler</h2>
        <p>
            Rezervasyon oluştururken ad soyad, telefon, e-posta, kişi sayısı, tarih,
            saat ve varsa özel not bilgileriniz alınabilir.
        </p>

        <h2>Bilgilerin Kullanım Amacı</h2>
        <ul>
            <li>Rezervasyonunuzu oluşturmak ve takip etmek,</li>
            <li>Restoran tarafından sizinle iletişime geçebilmek,</li>
            <li>Masa planlamasını doğru şekilde yapmak,</li>
            <li>Hizmet kalitesini artırmak.</li>
        </ul>

        <h2>Bilgilerin Korunması</h2>
        <p>
            Kişisel bilgileriniz izinsiz şekilde üçüncü kişilerle paylaşılmaz.
            Sistemimizde saklanan bilgiler yalnızca restoran hizmetleri kapsamında değerlendirilir.
        </p>

        <h2>İletişim</h2>
        <p>
            Gizlilik politikamızla ilgili sorularınız için info@elivra.com adresinden bizimle iletişime geçebilirsiniz.
        </p>
    ';

} elseif ($sayfa == "cerez") {

    $baslik = "Çerez Politikası";
    $altBaslik = "Web sitesi deneyiminizi geliştirmek için kullanılan çerezler";

    $icerik = '
        <p>
            ELİVRA web sitesi, kullanıcı deneyimini daha iyi hale getirmek ve sitenin
            düzgün çalışmasını sağlamak için çerezlerden yararlanabilir.
        </p>

        <h2>Çerez Nedir?</h2>
        <p>
            Çerezler, bir web sitesini ziyaret ettiğinizde tarayıcınızda saklanabilen küçük veri dosyalarıdır.
            Bu dosyalar site kullanımınızı kolaylaştırmak amacıyla kullanılabilir.
        </p>

        <h2>Çerezlerin Kullanım Amacı</h2>
        <ul>
            <li>Web sitesinin güvenli ve düzenli çalışmasını sağlamak,</li>
            <li>Kullanıcı oturumlarını hatırlamak,</li>
            <li>Site performansını iyileştirmek,</li>
            <li>Kullanıcı deneyimini geliştirmek.</li>
        </ul>

        <h2>Çerezleri Yönetme</h2>
        <p>
            Tarayıcı ayarlarınız üzerinden çerezleri silebilir, engelleyebilir veya izinlerini değiştirebilirsiniz.
            Ancak çerezlerin kapatılması durumunda web sitesinin bazı bölümleri beklenen şekilde çalışmayabilir.
        </p>

        <h2>Onay</h2>
        <p>
            Web sitemizi kullanmaya devam ederek çerez kullanımını kabul etmiş sayılırsınız.
        </p>
    ';

} elseif ($sayfa == "rezervasyon") {

    $baslik = "Rezervasyon Kuralları";
    $altBaslik = "ELİVRA’da sorunsuz bir deneyim için rezervasyon esasları";

    $icerik = '
        <p>
            ELİVRA Restaurant rezervasyon sistemi, misafirlerimize daha düzenli,
            kaliteli ve planlı bir hizmet sunmak amacıyla hazırlanmıştır.
        </p>

        <h2>Rezervasyon Günleri ve Saatleri</h2>
        <p>
            Rezervasyonlar Pazartesi - Cumartesi günleri arasında alınmaktadır.
            Pazar günü restoranımız kapalıdır. Yemek son sipariş saati 21:30’dur.
        </p>

        <h2>Rezervasyon Oluşturma</h2>
        <ul>
            <li>Rezervasyon sırasında kişi sayısı doğru seçilmelidir.</li>
            <li>Uygun tarih ve saat seçildikten sonra sistem otomatik olarak masa ataması yapar.</li>
            <li>Oluşturulan rezervasyonlar profil sayfası üzerinden görüntülenebilir.</li>
            <li>Misafir notu alanına özel istek, alerji veya masa tercihi yazılabilir.</li>
        </ul>

        <h2>Gecikme ve İptal</h2>
        <p>
            Rezervasyon saatinde restoranda bulunmanız rica olunur.
            Gelemeyeceğiniz durumlarda rezervasyonunuzu profil sayfanızdan silmeniz önerilir.
        </p>

        <h2>Masa Ataması</h2>
        <p>
            Masa ataması, seçilen kişi sayısına ve uygun masa durumuna göre sistem tarafından yapılır.
            Restoran yoğunluğuna göre masa yerleşiminde küçük değişiklikler olabilir.
        </p>
    ';

} elseif ($sayfa == "iade") {

    $baslik = "İade Politikası";
    $altBaslik = "Rezervasyon iptali ve ödeme bilgilendirmesi";

    $icerik = '
        <p>
            ELİVRA Restaurant web sitesi üzerinden yapılan rezervasyon işlemlerinde
            kart bilgileri yalnızca rezervasyon doğrulama alanı olarak tasarlanmıştır.
            Sistem üzerinden gerçek ödeme tahsilatı yapılmamaktadır.
        </p>

        <h2>Ödeme Durumu</h2>
        <p>
            Web sitesi üzerinden herhangi bir ücret tahsil edilmediği için online ödeme iadesi işlemi bulunmamaktadır.
        </p>

        <h2>Rezervasyon İptali</h2>
        <ul>
            <li>Misafirler oluşturdukları rezervasyonları profil sayfasından silebilir.</li>
            <li>Silinen rezervasyonlarda ayrılan masa tekrar uygun hale gelir.</li>
            <li>Yanlış tarih veya saat seçimi yapılırsa yeni rezervasyon oluşturulabilir.</li>
        </ul>

        <h2>Özel Durumlar</h2>
        <p>
            Özel etkinlik, grup rezervasyonu veya farklı talepler için restoran ile doğrudan iletişime geçilmesi önerilir.
        </p>

        <h2>İletişim</h2>
        <p>
            İptal, değişiklik veya rezervasyon sorularınız için info@elivra.com adresinden bizimle iletişime geçebilirsiniz.
        </p>
    ';

} else {

    $baslik = "Politika";
    $altBaslik = "Aradığınız içerik bulunamadı.";

    $icerik = '
        <p>
            Görüntülemek istediğiniz politika sayfası bulunamadı.
            Ana sayfaya dönerek tekrar seçim yapabilirsiniz.
        </p>
    ';
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $baslik; ?> - ELİVRA</title>
    <link rel="stylesheet" href="style.css?v=3000">
</head>

<body class="policy-body">

    <div class="policy-top">

        <div class="policy-logo" onclick="window.location.href='index.php'">
            ELİVRA
        </div>

        <div class="policy-close" onclick="window.location.href='index.php?panel=menu'">
    X
</div>

    </div>

    <div class="policy-wrapper">

        <p class="policy-small-title">
            ELİVRA RESTAURANT
        </p>

        <h1><?php echo $baslik; ?></h1>

        <p class="policy-subtitle">
            <?php echo $altBaslik; ?>
        </p>

        <div class="policy-content">
            <?php echo $icerik; ?>
        </div>

        <button class="policy-back-btn" onclick="window.location.href='index.php'">
            Ana Sayfaya Dön
        </button>

    </div>

</body>
</html>