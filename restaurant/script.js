
const foodImages = [
    "images/yemek1.jpg",
    "images/yemek2.jpg",
    "images/yemek3.jpg",
    "images/yemek4.jpg"
];

let currentImage = 0;

setInterval(function () {
    const slider = document.getElementById("foodSlider");

    if (!slider) {
        return;
    }

    slider.style.opacity = "0";

    setTimeout(function () {
        currentImage++;

        if (currentImage >= foodImages.length) {
            currentImage = 0;
        }

        slider.src = foodImages[currentImage];
        slider.style.opacity = "1";
    }, 500);

}, 4000);



function menuAc() {
    document.getElementById("menuPanel").style.display = "block";
}

function menuKapat() {
    document.getElementById("menuPanel").style.display = "none";
}




function menuDetayAc() {
    document.getElementById("menuPanel").style.display = "none";
    document.getElementById("menuDetailPanel").style.display = "block";
}

function menuDetayKapat() {
    document.getElementById("menuDetailPanel").style.display = "none";
    document.getElementById("menuPanel").style.display = "block";
}




function hakkimizdaDetayAc() {
    document.getElementById("menuPanel").style.display = "none";
    document.getElementById("aboutDetailPanel").style.display = "block";
}

function hakkimizdaDetayKapat() {
    document.getElementById("aboutDetailPanel").style.display = "none";
    document.getElementById("menuPanel").style.display = "block";
}




function showStep(stepId) {
    const steps = document.querySelectorAll(".reservation-step");

    steps.forEach(function(step) {
        step.classList.remove("active");
    });

    const targetStep = document.getElementById(stepId);
    if (targetStep) {
        targetStep.classList.add("active");
    }
}


function selectGuest(number, event) {
    document.getElementById("kisiInput").value = number;

    const buttons = document.querySelectorAll(".guest-grid button");

    buttons.forEach(function(btn) {
        btn.classList.remove("selected");
    });

  
    const targetElement = event ? event.target : window.event.srcElement;
    if (targetElement) {
        targetElement.classList.add("selected");
    }

    showStep("stepDate");
}

function selectDate(dateValue, event) {
    document.getElementById("tarihInput").value = dateValue;

    const buttons = document.querySelectorAll(".date-grid button");

    buttons.forEach(function(btn) {
        btn.classList.remove("selected");
    });

    const targetElement = event ? event.target : window.event.srcElement;
    if (targetElement) {
        targetElement.classList.add("selected");
    }

    showStep("stepTime");
}

function selectTime(timeValue, event) {
    document.getElementById("saatInput").value = timeValue;

    const buttons = document.querySelectorAll(".time-grid button");

    buttons.forEach(function(btn) {
        btn.classList.remove("selected");
    });

    const targetElement = event ? event.target : window.event.srcElement;
    if (targetElement) {
        targetElement.classList.add("selected");
    }

    showStep("stepNote");
}

function kontrolEt() {
    const adsoyad = document.getElementById("adsoyad") ? document.getElementById("adsoyad").value.trim() : "";
    const telefon = document.getElementById("telefon") ? document.getElementById("telefon").value.trim() : "";

    
    if (document.getElementById("adsoyad") && adsoyad === "") {
        alert("Lütfen ad soyad bilginizi giriniz.");
        return;
    }

    if (document.getElementById("telefon") && telefon === "") {
        alert("Lütfen telefon bilginizi giriniz.");
        return;
    }

    showStep("stepConfirm");
}



document.addEventListener("DOMContentLoaded", function () {
    const menuCategories = document.querySelectorAll(".menu-detail-right .menu-category");

    menuCategories.forEach(function (category) {
        const title = category.querySelector("h3");

        if (title) {
            title.addEventListener("click", function () {

                const isOpen = category.classList.contains("active");

                menuCategories.forEach(function (item) {
                    item.classList.remove("active");
                });

                if (!isOpen) {
                    category.classList.add("active");
                }
            });
        }
    });
});




function sicakIcecekGoster() {
    const sicak = document.getElementById("sicakIcecekler");
    const soguk = document.getElementById("sogukIcecekler");
    
    if (sicak && soguk) {
        sicak.classList.add("active");
        soguk.classList.remove("active");
    }
}

function sogukIcecekGoster() {
    const sicak = document.getElementById("sicakIcecekler");
    const soguk = document.getElementById("sogukIcecekler");
    
    if (sicak && soguk) {
        soguk.classList.add("active");
        sicak.classList.remove("active");
    }
}


document.addEventListener("DOMContentLoaded", function () {
    favoriKalpleriHazirla();
});

function favoriKalpleriHazirla() {
    const menuCategories = document.querySelectorAll(".menu-detail-right .menu-category:not(.drink-category)");

    if (menuCategories.length === 0) {
        return;
    }

    fetch("favorileri_getir.php")
        .then(function(response) {
            return response.json();
        })
        .then(function(favoriler) {

            menuCategories.forEach(function(category) {
                const kategoriBaslik = category.querySelector("h3");
                const kategori = kategoriBaslik ? kategoriBaslik.innerText.trim() : "";

                const yemekSatirlari = category.querySelectorAll("p");

                yemekSatirlari.forEach(function(satir) {
                    const yemekSpan = satir.querySelector("span");

                    if (!yemekSpan) {
                        return;
                    }

                    if (satir.querySelector(".favorite-heart")) {
                        return;
                    }

                    const yemekAdi = yemekSpan.innerText.trim();

                    const kalp = document.createElement("button");
                    kalp.type = "button";
                    kalp.className = "favorite-heart";
                    kalp.innerText = "♡";

                    if (favoriler.includes(yemekAdi)) {
                        kalp.classList.add("active");
                        kalp.innerText = "♥";
                    }

                    kalp.onclick = function(event) {
                        event.stopPropagation();
                        menuFavoriDegistir(kalp, yemekAdi, kategori);
                    };

                    satir.insertBefore(kalp, satir.firstChild);
                });
            });
        })
        .catch(function(error) {
            console.log("Favoriler yüklenemedi:", error);
        });
}

function menuFavoriDegistir(button, yemekAdi, kategori) {
    const formData = new FormData();
    formData.append("yemek_adi", yemekAdi);
    formData.append("kategori", kategori);

    fetch("favori_ekle.php", {
        method: "POST",
        body: formData
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if (data.durum === "giris_yok") {
            alert("Favorilere eklemek için önce giriş yapmalısınız.");
            window.location.href = "login.php";
            return;
        }

        if (data.durum === "eklendi") {
            button.classList.add("active");
            button.innerText = "♥";
        }

        if (data.durum === "silindi") {
            button.classList.remove("active");
            button.innerText = "♡";
        }
    })
    .catch(function(error) {
        console.log("Favori işlemi hatası:", error);
    });
}
