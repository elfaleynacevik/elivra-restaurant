<?php
session_start();

if (!isset($_SESSION["musteri_id"]) && !isset($_SESSION["kullanici_id"])) {
    header("Location: login.php");
    exit();
}

$adsoyad = isset($_SESSION["adsoyad"]) ? $_SESSION["adsoyad"] : (isset($_SESSION["musteri_adsoyad"]) ? $_SESSION["musteri_adsoyad"] : "Misafir");
$email = isset($_SESSION["email"]) ? $_SESSION["email"] : "";
$telefon = isset($_SESSION["telefon"]) ? $_SESSION["telefon"] : "";
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Rezervasyon - ELİVRA</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="reservation-new-body">

    
    <div class="reservation-new-top">

        <div class="reservation-new-logo" onclick="window.location.href='index.php'">
            ELİVRA
        </div>

        <div class="reservation-new-actions">
            <button type="button" onclick="window.location.href='profile.php'">
                Profile Dön
            </button>

            <button type="button" class="reservation-close-btn" onclick="window.location.href='profile.php'">
                X
            </button>
        </div>

    </div>


    
    <div class="reservation-new-wrapper">

        <form action="rezervasyon_ekle.php" method="POST" id="reservationForm">

            <input type="hidden" name="kisi" id="kisiInput">
            <input type="hidden" name="tarih" id="tarihInput">
            <input type="hidden" name="saat" id="saatInput">

            
            <div class="reservation-block open" id="guestBlock">

                <div class="reservation-block-head">
                    <div>
                        <span>1.</span>
                        <h2>Kişi sayısı</h2>
                        <p>Rezervasyonunuzdaki kişi sayısını seçin.</p>
                    </div>

                    <strong id="guestSelectedText">Seçilmedi</strong>
                </div>

                <div class="reservation-block-body">
                    <div class="guest-new-grid">
                        <button type="button" onclick="selectGuest(1, this)">1</button>
                        <button type="button" onclick="selectGuest(2, this)">2</button>
                        <button type="button" onclick="selectGuest(3, this)">3</button>
                        <button type="button" onclick="selectGuest(4, this)">4</button>
                        <button type="button" onclick="selectGuest(5, this)">5</button>
                        <button type="button" onclick="selectGuest(6, this)">6</button>
                        <button type="button" onclick="selectGuest(7, this)">7</button>
                        <button type="button" onclick="selectGuest(8, this)">8</button>
                    </div>
                </div>

            </div>


            <
            <div class="reservation-block" id="dateBlock">

                <div class="reservation-block-head">
                    <div>
                        <span>2.</span>
                        <h2>Rezervasyon tarihi</h2>
                        <p>Uygun masa bulunan tarihleri seçebilirsiniz.</p>
                    </div>

                    <strong id="dateSelectedText">Tarih</strong>
                </div>

                <div class="reservation-block-body">

                    <div id="dateLoading" class="reservation-loading">
                        Önce kişi sayısı seçiniz.
                    </div>

                    <div class="calendar-box" id="calendarBox" style="display:none;">

                        <div class="calendar-top">
                            <button type="button" onclick="oncekiAy()">‹</button>
                            <h3 id="calendarTitle">Mayıs 2026</h3>
                            <button type="button" onclick="sonrakiAy()">›</button>
                        </div>

                        <div class="calendar-weekdays">
                            <span>Pzt</span>
                            <span>Sal</span>
                            <span>Çar</span>
                            <span>Per</span>
                            <span>Cum</span>
                            <span>Cmt</span>
                            <span>Paz</span>
                        </div>

                        <div class="calendar-days" id="calendarDays"></div>

                    </div>

                </div>

            </div>


          
            <div class="reservation-block" id="timeBlock">

                <div class="reservation-block-head">
                    <div>
                        <span>3.</span>
                        <h2>Rezervasyon saati</h2>
                        <p>Seçtiğiniz tarih için uygun saatleri seçin.</p>
                    </div>

                    <strong id="timeSelectedText">Saat</strong>
                </div>

                <div class="reservation-block-body">

                    <div id="timeLoading" class="reservation-loading">
                        Önce tarih seçiniz.
                    </div>

                    <div class="time-new-grid" id="timeGrid"></div>

                </div>

            </div>


          
<div class="reservation-block" id="noteBlock">

    <div class="reservation-block-head">
        <div>
            <span>4.</span>
            <h2>Notunuz</h2>
            <p>Alerji, özel istek veya masa tercihiniz varsa yazabilirsiniz.</p>
        </div>

        <strong>İsteğe bağlı</strong>
    </div>

    <div class="reservation-block-body">

        <textarea 
            name="rez_not" 
            class="reservation-note-new" 
            placeholder="Örn: Pencere kenarı masa tercih edilir."
        ></textarea>

        <button 
            type="button" 
            class="reservation-note-next"
            onclick="blockAc('cardBlock')"
        >
            Kart Bilgilerine Geç
        </button>

    </div>

</div>


            
            <div class="reservation-block" id="cardBlock">

                <div class="reservation-block-head">
                    <div>
                        <span>5.</span>
                        <h2>Kart Bilgileri</h2>
                        <p>Rezervasyon garantisi için kart bilgilerinizi giriniz.</p>
                    </div>

                    <strong>Güvenli</strong>
                </div>

                <div class="reservation-block-body">

                    <div class="card-info-warning">
                        Rezervasyonunuza gelmemeniz durumunda restoran politikasına göre işlem yapılabilir.
                        Kart bilgileriniz sistemde saklanmaz.
                    </div>

                    <div class="card-form-grid">

                        <div>
                            <label>Kart Sahibi Ad Soyad *</label>
                            <input type="text" id="cardName" placeholder="Ad Soyad">
                        </div>

                        <div>
                            <label>Kart Numarası *</label>
                            <input type="text" id="cardNumber" maxlength="19" placeholder="0000 0000 0000 0000">
                        </div>

                        <div>
                            <label>Son Kullanma Tarihi *</label>
                            <input type="text" id="cardDate" maxlength="5" placeholder="AA/YY">
                        </div>

                        <div>
                            <label>CVV Kodu *</label>
                            <input type="password" id="cardCvv" maxlength="4" placeholder="123">
                        </div>

                    </div>

                </div>

            </div>


            <div class="reservation-bottom-area">

                <div class="reservation-summary-card">

                    <div class="summary-title">
                        <span>▣</span>
                        <h3>Rezervasyon Özeti</h3>
                    </div>

                    <p><b>Kişi Sayısı:</b> <span id="summaryGuest">-</span></p>
                    <p><b>Tarih:</b> <span id="summaryDate">-</span></p>
                    <p><b>Saat:</b> <span id="summaryTime">-</span></p>
                    <p><b>Ad Soyad:</b> <?php echo htmlspecialchars($adsoyad); ?></p>

                </div>

                <div class="reservation-confirm-area">

                    <label class="reservation-check">
                        <input type="checkbox" id="ruleCheck">
                        <span>Rezervasyon kurallarını okudum ve kabul ediyorum.</span>
                    </label>

                    <label class="reservation-check">
                        <input type="checkbox" id="privacyCheck">
                        <span>Kişisel verilerimin işlenmesini onaylıyorum.</span>
                    </label>

                    <button type="submit" class="reservation-submit-new">
                        Rezervasyonu Onayla
                    </button>

                    <p class="secure-text">
                        Kart bilgileriniz kaydedilmez. Rezervasyon bilgileriniz e-posta adresinize gönderilir.
                    </p>

                </div>

            </div>

        </form>

    </div>


<script>
let uygunTarihVerileri = [];
let aktifYil = null;
let aktifAy = null;

document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("guestBlock").classList.add("open");

    const cardDateInput = document.getElementById("cardDate");
    const cardNumberInput = document.getElementById("cardNumber");

    cardDateInput.addEventListener("input", function () {
        let value = this.value.replace(/\D/g, "");

        if (value.length > 4) {
            value = value.substring(0, 4);
        }

        if (value.length >= 3) {
            value = value.substring(0, 2) + "/" + value.substring(2);
        }

        this.value = value;
    });

    cardNumberInput.addEventListener("input", function () {
        let value = this.value.replace(/\D/g, "");

        if (value.length > 16) {
            value = value.substring(0, 16);
        }

        this.value = value.replace(/(.{4})/g, "$1 ").trim();
    });
});

function blockAc(blockId) {
    const blocks = document.querySelectorAll(".reservation-block");

    blocks.forEach(function(block) {
        block.classList.remove("open");
    });

    document.getElementById(blockId).classList.add("open");
}

function selectGuest(number, button) {
    document.getElementById("kisiInput").value = number;
    document.getElementById("tarihInput").value = "";
    document.getElementById("saatInput").value = "";

    document.getElementById("guestSelectedText").innerText = number + " Kişi";
    document.getElementById("dateSelectedText").innerText = "Tarih";
    document.getElementById("timeSelectedText").innerText = "Saat";

    document.getElementById("summaryGuest").innerText = number + " Kişi";
    document.getElementById("summaryDate").innerText = "-";
    document.getElementById("summaryTime").innerText = "-";

    const buttons = document.querySelectorAll(".guest-new-grid button");

    buttons.forEach(function(btn) {
        btn.classList.remove("selected");
    });

    button.classList.add("selected");

    blockAc("dateBlock");
    uygunTarihleriGetir(number);
}

function uygunTarihleriGetir(kisi) {
    const loading = document.getElementById("dateLoading");
    const calendarBox = document.getElementById("calendarBox");

    loading.style.display = "block";
    loading.innerText = "Uygun tarihler yükleniyor...";
    calendarBox.style.display = "none";

    fetch("uygun_tarihler.php?kisi=" + kisi)
        .then(function(response) {
            if (!response.ok) {
                throw new Error("Tarih dosyası çalışmadı.");
            }

            return response.json();
        })
        .then(function(data) {
            uygunTarihVerileri = data;

            if (data.length === 0) {
                loading.innerText = "Uygun tarih bulunamadı.";
                return;
            }

            const ilkTarih = new Date(data[0].tarih + "T00:00:00");

            aktifYil = ilkTarih.getFullYear();
            aktifAy = ilkTarih.getMonth();

            loading.style.display = "none";
            calendarBox.style.display = "block";

            takvimiCiz();
        })
        .catch(function(error) {
            loading.style.display = "block";
            loading.innerText = "Tarihler yüklenemedi. uygun_tarihler.php dosyasını kontrol edin.";
            console.log(error);
        });
}

function takvimiCiz() {
    const calendarDays = document.getElementById("calendarDays");
    const calendarTitle = document.getElementById("calendarTitle");

    const aylar = [
        "Ocak", "Şubat", "Mart", "Nisan", "Mayıs", "Haziran",
        "Temmuz", "Ağustos", "Eylül", "Ekim", "Kasım", "Aralık"
    ];

    calendarTitle.innerText = aylar[aktifAy] + " " + aktifYil;
    calendarDays.innerHTML = "";

    const dataMap = {};

    uygunTarihVerileri.forEach(function(item) {
        dataMap[item.tarih] = item;
    });

    const ilkGun = new Date(aktifYil, aktifAy, 1);
    const sonGunSayisi = new Date(aktifYil, aktifAy + 1, 0).getDate();

    let baslangicBosluk = ilkGun.getDay();

    if (baslangicBosluk === 0) {
        baslangicBosluk = 6;
    } else {
        baslangicBosluk = baslangicBosluk - 1;
    }

    for (let i = 0; i < baslangicBosluk; i++) {
        const bos = document.createElement("div");
        bos.className = "calendar-empty";
        calendarDays.appendChild(bos);
    }

    for (let gun = 1; gun <= sonGunSayisi; gun++) {
        const tarihText = aktifYil + "-" + String(aktifAy + 1).padStart(2, "0") + "-" + String(gun).padStart(2, "0");
        const veri = dataMap[tarihText];

        const btn = document.createElement("button");
        btn.type = "button";
        btn.innerText = gun;

        if (!veri) {
            btn.classList.add("calendar-disabled");
            btn.disabled = true;
        } else if (!veri.uygun) {
            btn.classList.add("calendar-disabled");
            btn.disabled = true;
        } else {
            btn.classList.add("calendar-available");

            btn.onclick = function() {
                selectDate(tarihText, btn);
            };
        }

        calendarDays.appendChild(btn);
    }
}

function oncekiAy() {
    aktifAy--;

    if (aktifAy < 0) {
        aktifAy = 11;
        aktifYil--;
    }

    takvimiCiz();
}

function sonrakiAy() {
    aktifAy++;

    if (aktifAy > 11) {
        aktifAy = 0;
        aktifYil++;
    }

    takvimiCiz();
}

function selectDate(dateValue, button) {
    document.getElementById("tarihInput").value = dateValue;
    document.getElementById("saatInput").value = "";

    document.getElementById("dateSelectedText").innerText = dateValue;
    document.getElementById("summaryDate").innerText = dateValue;
    document.getElementById("summaryTime").innerText = "-";
    document.getElementById("timeSelectedText").innerText = "Saat";

    const buttons = document.querySelectorAll(".calendar-days button");

    buttons.forEach(function(btn) {
        btn.classList.remove("selected");
    });

    button.classList.add("selected");

    blockAc("timeBlock");
    uygunSaatleriGetir();
}

function uygunSaatleriGetir() {
    const kisi = document.getElementById("kisiInput").value;
    const tarih = document.getElementById("tarihInput").value;

    const timeGrid = document.getElementById("timeGrid");
    const loading = document.getElementById("timeLoading");

    timeGrid.innerHTML = "";
    loading.style.display = "block";
    loading.innerText = "Uygun saatler yükleniyor...";

    fetch("uygun_saatler.php?kisi=" + kisi + "&tarih=" + tarih)
        .then(function(response) {
            if (!response.ok) {
                throw new Error("Saat dosyası çalışmadı.");
            }

            return response.json();
        })
        .then(function(data) {
            loading.style.display = "none";
            timeGrid.innerHTML = "";

            if (data.length === 0) {
                timeGrid.innerHTML = "<p>Uygun saat bulunamadı.</p>";
                return;
            }

            data.forEach(function(item) {
                const btn = document.createElement("button");
                btn.type = "button";
                btn.innerText = item.saat;

                if (item.uygun) {
                    btn.onclick = function() {
                        selectTime(item.saat, btn);
                    };
                } else {
                    btn.disabled = true;
                    btn.classList.add("time-disabled");
                }

                timeGrid.appendChild(btn);
            });
        })
        .catch(function(error) {
            loading.style.display = "block";
            loading.innerText = "Saatler yüklenemedi. uygun_saatler.php dosyasını kontrol edin.";
            console.log(error);
        });
}

function selectTime(timeValue, button) {
    document.getElementById("saatInput").value = timeValue;

    document.getElementById("timeSelectedText").innerText = timeValue;
    document.getElementById("summaryTime").innerText = timeValue;

    const buttons = document.querySelectorAll(".time-new-grid button");

    buttons.forEach(function(btn) {
        btn.classList.remove("selected");
    });

    button.classList.add("selected");

    blockAc("noteBlock");
}

document.getElementById("reservationForm").addEventListener("submit", function(e) {
    const kisi = document.getElementById("kisiInput").value;
    const tarih = document.getElementById("tarihInput").value;
    const saat = document.getElementById("saatInput").value;

    const cardName = document.getElementById("cardName").value.trim();
    const cardNumber = document.getElementById("cardNumber").value.replace(/\s/g, "");
    let cardDate = document.getElementById("cardDate").value.trim();
    const cardCvv = document.getElementById("cardCvv").value.trim();

    const ruleCheck = document.getElementById("ruleCheck").checked;
    const privacyCheck = document.getElementById("privacyCheck").checked;

    cardDate = cardDate.replace(/\D/g, "");

    if (cardDate.length === 4) {
        cardDate = cardDate.substring(0, 2) + "/" + cardDate.substring(2, 4);
        document.getElementById("cardDate").value = cardDate;
    }

    if (kisi === "" || tarih === "" || saat === "") {
        alert("Lütfen kişi sayısı, tarih ve saat seçiniz.");
        e.preventDefault();
        return;
    }

    if (cardName === "" || cardNumber === "" || cardDate === "" || cardCvv === "") {
        alert("Lütfen kart bilgilerini eksiksiz giriniz.");
        blockAc("cardBlock");
        e.preventDefault();
        return;
    }

    if (!/^[0-9]{12,19}$/.test(cardNumber)) {
        alert("Kart numarası geçerli değil.");
        blockAc("cardBlock");
        e.preventDefault();
        return;
    }

    if (!/^(0[1-9]|1[0-2])\/[0-9]{2}$/.test(cardDate)) {
        alert("Son kullanma tarihi geçerli değil. Örnek: 12/28");
        blockAc("cardBlock");
        e.preventDefault();
        return;
    }

    if (!/^[0-9]{3,4}$/.test(cardCvv)) {
        alert("CVV kodu geçerli değil.");
        blockAc("cardBlock");
        e.preventDefault();
        return;
    }

    if (!ruleCheck || !privacyCheck) {
        alert("Lütfen rezervasyon kurallarını ve kişisel veri onayını işaretleyiniz.");
        e.preventDefault();
        return;
    }
});
</script>

</body>
</html>