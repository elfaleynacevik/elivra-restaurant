<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>ELİVRA</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    
    <div class="top-panel">
        <div class="logo">ELİVRA</div>

        <div class="top-right">
            <button class="login-btn" onclick="window.location.href='login.php'">
                Giriş Yap
            </button>

            <div class="equal-menu" onclick="menuAc()">
                =
            </div>
        </div>
    </div>

    
    <div class="main-area">

        
        <div class="image-box">
            <img id="foodSlider" src="images/yemek1.jpg" alt="Yemek Görseli">
        </div>

        
        <div class="reservation-btn" onclick="window.location.href='reservation.php'">
            REZERVASYON
        </div>

    </div>

>
<div class="quote-section">

    <div class="quote-image">
        <img src="images/mekan.jpg" alt="ELİVRA Mekan">
    </div>

    <div class="quote-content">
        <h1>Her detay, unutulmaz bir akşam için tasarlandı.</h1>

        <p>
            ELİVRA’da lezzet; atmosfer, zarafet ve özenli sunumla tamamlanan özel bir deneyime dönüşür.
        </p>
    </div>

</div>


<div class="footer-section">

    <div class="footer-box footer-brand">
        <h2>ELİVRA</h2>
        <p>
            Her detayı özenle düşünülmüş bir lezzet deneyimi.
            Sizi ağırlamaktan mutluluk duyarız.
        </p>

        <div class="socials">
            <span>◎</span>
            <span>f</span>
            <span>x</span>
            <span>in</span>
        </div>
    </div>

    <div class="footer-box">
        <h3>İLETİŞİM</h3>
        <p>İstanbul / Beyoğlu</p>
        <p>+90 555 555 55 55</p>
        <p>info@elivra.com</p>
    </div>

    <div class="footer-box">
        <h3>ÇALIŞMA SAATLERİ</h3>
        <p>Pazartesi - Cumartesi&nbsp;&nbsp; 18:00 - 24:00</p>
        <p>Pazar&nbsp;&nbsp; Kapalı</p>
    </div>

    <div class="footer-box">
        <h3>BÜLTEN</h3>
        <p>Özel etkinliklerimiz ve lezzet önerilerimizden haberdar olun.</p>

        <div class="newsletter">
            <input type="email" placeholder="E-posta adresiniz">
            <button>→</button>
        </div>
    </div>

    <div class="footer-bottom">
        © 2026 ELİVRA Restaurant. Tüm hakları saklıdır.
    </div>

</div>


    
    <div 
        class="menu-panel" 
        id="menuPanel"
        <?php if (isset($_GET["panel"]) && $_GET["panel"] == "menu") { echo 'style="display:block;"'; } ?>
    >

       
        <div class="panel-logo">ELİVRA</div>

        <div class="panel-close" onclick="menuKapat()">X</div>

       
        <div class="panel-left">
            <h2 onclick="menuDetayAc()">Menü</h2>
            <h2 onclick="hakkimizdaDetayAc()">Hakkımızda</h2>
        </div>

        
        <div class="panel-right">

            <h3>Çalışma Saatleri</h3>

            <p>
                ELİVRA Pazartesi-Cumartesi günleri açıktır.<br>
                Pazar günü kapalıdır.<br>
                Restaurant açılış 18:00 - kapanış 24:00.<br>
                Yemek son sipariş 21:30.
            </p>

            <h3>İletişim</h3>

            <p>
                ELİVRA Restaurant<br>
                İstanbul / Beyoğlu<br>
                info@elivra.com<br>
                +90 555 555 55 55
            </p>

        </div>

        
        <div class="panel-reservation" onclick="window.location.href='reservation.php'">
            Rezervasyon
        </div>

        
        <div class="panel-footer">
            <span onclick="window.location.href='politika.php?sayfa=gizlilik'">Gizlilik Politikası</span>
            <span onclick="window.location.href='politika.php?sayfa=cerez'">Çerez Politikası</span>
            <span onclick="window.location.href='politika.php?sayfa=rezervasyon'">Rezervasyon Kuralları</span>
            <span onclick="window.location.href='politika.php?sayfa=iade'">İade Politikası</span>
        </div>

    </div>


<div 
    class="menu-detail-panel" 
    id="menuDetailPanel"
    <?php if (isset($_GET["panel"]) && $_GET["panel"] == "menuDetail") { echo 'style="display:block;"'; } ?>
>

    <div 
        class="menu-detail-close" 
        onclick="<?php echo (isset($_GET['return']) && $_GET['return'] == 'profile') ? "window.location.href='profile.php'" : "menuDetayKapat()"; ?>"
    >
        X
    </div>

    
    <div class="menu-detail-left">

        <img src="images/yemek2.jpg" alt="Menü Görseli">

        <div class="menu-image-text">
            <h1>MENÜ</h1>
            <p>ELİVRA’nın seçkin lezzetleri</p>
        </div>

    </div>

    
    <div class="menu-detail-right">

        <h2>Menümüz</h2>

        <div class="menu-category">
            <h3>Başlangıçlar</h3>

            <p><span>Somon Tartar</span> <b>₺320</b></p>
            <p><span>Keçi Peynirli Roka Salatası</span> <b>₺270</b></p>
            <p><span>Trüflü Patates Kreması</span> <b>₺250</b></p>
            <p><span>Karamelize Soğanlı Bruschetta</span> <b>₺230</b></p>
            <p><span>Fırınlanmış Brie Peyniri</span> <b>₺290</b></p>
            <p><span>Marine Enginar Kalbi</span> <b>₺240</b></p>
            <p><span>Baharatlı Karides Güveç</span> <b>₺340</b></p>
            <p><span>Fesleğenli Burrata</span> <b>₺310</b></p>
        </div>

        <div class="menu-category">
            <h3>Ara Sıcaklar</h3>

            <p><span>Karides Tempura</span> <b>₺360</b></p>
            <p><span>Peynir Dolgulu Kabak Çiçeği</span> <b>₺300</b></p>
            <p><span>Kremalı Deniz Mahsulleri Graten</span> <b>₺390</b></p>
            <p><span>Fırınlanmış Hellim ve Domates Confit</span> <b>₺270</b></p>
            <p><span>Safranlı Mini Risotto Topları</span> <b>₺310</b></p>
            <p><span>Baharatlı Dana Kroket</span> <b>₺330</b></p>
            <p><span>Trüf Kremalı Mantar Volovan</span> <b>₺295</b></p>
            <p><span>Otlu Tereyağlı Mini Patates Graten</span> <b>₺250</b></p>
        </div>

        <div class="menu-category">
            <h3>Ana Yemekler</h3>

            <p><span>Dana Kaburga</span> <b>₺690</b></p>
            <p><span>Izgara Levrek</span> <b>₺560</b></p>
            <p><span>Fileto Bonfile</span> <b>₺740</b></p>
            <p><span>Safranlı Risotto</span> <b>₺430</b></p>
            <p><span>Kuzu İncik</span> <b>₺680</b></p>
            <p><span>Trüf Soslu Tavuk Roulade</span> <b>₺480</b></p>
            <p><span>Deniz Mahsullü Linguine</span> <b>₺520</b></p>
            <p><span>Fırınlanmış Somon</span> <b>₺590</b></p>
            <p><span>Mantar Soslu Antrikot</span> <b>₺720</b></p>
            <p><span>Sebzeli Gnocchi</span> <b>₺390</b></p>
            <p><span>Asya Soslu Dana Dilimleri</span> <b>₺610</b></p>
            <p><span>Otlu Tereyağlı Tavuk Izgara</span> <b>₺450</b></p>
            <p><span>Portakal Soslu Ördek Göğsü</span> <b>₺650</b></p>
            <p><span>Kremalı Ispanaklı Ravioli</span> <b>₺410</b></p>
            <p><span>Fesleğenli Domates Soslu Izgara Köfte</span> <b>₺460</b></p>
        </div>

        <div class="menu-category">
            <h3>Tatlılar</h3>

            <p><span>Çikolatalı Sufle</span> <b>₺260</b></p>
            <p><span>Limonlu Cheesecake</span> <b>₺230</b></p>
            <p><span>Karamelize Armut</span> <b>₺240</b></p>
            <p><span>Vanilyalı Panna Cotta</span> <b>₺220</b></p>
            <p><span>Frambuazlı Tiramisu</span> <b>₺250</b></p>
            <p><span>Fıstıklı San Sebastian</span> <b>₺270</b></p>
            <p><span>Bal Kabaklı Crème Brûlée</span> <b>₺245</b></p>
            <p><span>Orman Meyveli Pavlova</span> <b>₺255</b></p>
        </div>

        <div class="menu-category drink-category">
            <h3>İçecekler</h3>

            <div class="drink-area">

                <div class="drink-buttons">
                    <button type="button" onclick="sicakIcecekGoster()">Sıcak İçecekler</button>
                    <button type="button" onclick="sogukIcecekGoster()">Soğuk İçecekler</button>
                </div>

                <div class="drink-list" id="sicakIcecekler">
                    <p><span>Filtre Kahve</span> <b>₺95</b></p>
                    <p><span>Türk Kahvesi</span> <b>₺85</b></p>
                    <p><span>Espresso</span> <b>₺90</b></p>
                    <p><span>Cappuccino</span> <b>₺120</b></p>
                    <p><span>Caffe Latte</span> <b>₺125</b></p>
                    <p><span>Sıcak Çikolata</span> <b>₺130</b></p>
                    <p><span>Kış Çayı</span> <b>₺110</b></p>
                    <p><span>Yeşil Çay</span> <b>₺90</b></p>
                </div>

                <div class="drink-list" id="sogukIcecekler">
                    <p><span>Ev Yapımı Limonata</span> <b>₺120</b></p>
                    <p><span>Berry Cooler</span> <b>₺145</b></p>
                    <p><span>Naneli Lime Soda</span> <b>₺135</b></p>
                    <p><span>Soğuk Kahve</span> <b>₺140</b></p>
                    <p><span>Iced Latte</span> <b>₺145</b></p>
                    <p><span>Şeftalili Ice Tea</span> <b>₺115</b></p>
                    <p><span>Portakallı Fresh</span> <b>₺150</b></p>
                    <p><span>Maden Suyu</span> <b>₺65</b></p>
                </div>

            </div>
        </div>

    </div>

</div>



<div 
    class="about-detail-panel" 
    id="aboutDetailPanel"
    <?php if (isset($_GET["panel"]) && $_GET["panel"] == "about") { echo 'style="display:block;"'; } ?>
>

    <div 
        class="about-detail-close" 
        onclick="<?php echo (isset($_GET['return']) && $_GET['return'] == 'profile') ? "window.location.href='profile.php'" : "hakkimizdaDetayKapat()"; ?>"
    >
        X
    </div>

    
    <div class="about-new-logo">ELİVRA</div>

   
    <div class="about-new-layout">

        
        <div class="about-new-image about-image-main">
            <img src="images/hakk1.jpg" alt="ELİVRA Hakkımızda">
        </div>

        
        <div class="about-new-content">

           <h1>Hakkımızda</h1>

        <p class="about-small-title">
    GEÇMİŞTEN İLHAM ALAN, GELECEĞE DOKUNAN BİR LEZZET YOLCULUĞU
        </p>

            <p>
                ELİVRA, mutfağın özündeki sadeliği zarafetle buluşturmak için kuruldu.
                Geçmişten gelen misafirperverlik kültürünü, modern gastronominin incelikleriyle
                yeniden yorumluyoruz.
            </p>

            <p>
                Her tabakta mevsimin en iyi ürünlerini, özenli tekniklerle ve güçlü bir lezzet anlayışıyla
                bir araya getiriyoruz. Bizim için yemek yalnızca bir sunum değil; atmosferi, hikâyesi
                ve bıraktığı hisle tamamlanan özel bir deneyimdir.
            </p>

            <div class="about-values">

                <div class="about-value-card">
                    <h3>Geçmiş</h3>
                    <p>Geleneksel lezzet anlayışından ve misafirperverlik kültüründen ilham alıyoruz.</p>
                </div>

                <div class="about-value-card">
                    <h3>Bugün</h3>
                    <p>Her tabakta dengeli tatlar, sade sunumlar ve sakin bir atmosfer sunuyoruz.</p>
                </div>

                <div class="about-value-card">
                    <h3>Gelecek</h3>
                    <p>Sürdürülebilir, yenilikçi ve hatırlanabilir bir restoran deneyimi hedefliyoruz.</p>
                </div>

            </div>

        </div>

    </div>

    
    <div class="about-future-section">

        <div class="about-future-text">

            <h2>Geleceğe Bakış</h2>

            <p>
                ELİVRA’nın vizyonu, yalnızca bugünün değil; yarının da hafızalarda yer edecek
                restoran deneyimini oluşturmaktır. Yenilikçi dokunuşlar, sürdürülebilir yaklaşım
                ve sürekli gelişen mutfak anlayışımızla her ziyareti unutulmaz kılmayı hedefliyoruz.
            </p>

        </div>

        <div class="about-new-image about-image-second">
            <img src="images/hakk2.jpg" alt="ELİVRA Mutfak">
        </div>

    </div>

</div>

<script src="script.js"></script>
</body>
</html>