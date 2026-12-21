<?php
require_once "db.php";
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kişisel Portföyüm</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f3f0;
            color: #333;
        }

        header {
            background: #222;
            color: white;
            padding: 25px;
            text-align: center;
        }

        nav {
            background: #333;
            padding: 15px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 15px;
        }

        .hero {
            text-align: center;
            padding: 100px 20px;
        }

        .hero h1 {
            font-size: 40px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 25px;
        }

        .button {
            background: #8b6f58;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<header>
    <h2>Kişisel Portföyüm</h2>
</header>

<nav>
    <a href="#">Ana Sayfa</a>
    <a href="#hakkimda">Hakkımda</a>
    <a href="#projeler">Projelerim</a>
    <a href="#iletisim">İletişim</a>
</nav>
<section class="hero">
    <div class="profil-resmi">SY</div>

    <h1>Merhaba,Portfolyoma Hoş Geldiniz!</h1>

    <h2>Bilgisayar Programcılığı Öğrencisi</h2>

    <p>
        Yazılım, web tasarımı ve teknoloji alanında
        kendimi geliştiriyorum.
    </p>

    <a href="#hakkimda" class="button">Beni Tanıyın</a>
    <a href="cv.php" class="button"
    target="_blank">
        CV'mi görüntüle ve indir
</a>
</section>

<section id="hakkimda" style="padding:60px
20px; text-align:center;">
    <h2>hakkımda</h2>

    <p style="max-width:650px; margin:20px
auto; line-height:1.8;">
        merhaba ben bilgisayar programcılığı öğrencisiyim.
        yazılım,web tasarımı ve teknoloji alanlarına ilgi duyuyorum.
        kendimi sürekli geliştirerek yeni projeler üretmeyi hedefliyorum.
    </p>
</section>
<section id="egitim" style="padding:50px 20px; text-align:center;">
    <h2>Eğitimim</h2>
    <h3>Dicle Üniversitesi</h3>
    <p>Bilgisayar Programcılığı</p>
    <p>Ön Lisans</p>
</section>
<section id="egitim" style="padding:50px 20px; text-align:center;">
    <h2>Eğitimim</h2>
    <h3>Dicle Üniversitesi</h3>
    <p>Bilgisayar Programcılığı</p>
    <p>Ön Lisans</p>
</section>
<section id="yetenekler" style="padding:50px 20px; text-align:center;">
    <h2>Yeteneklerim</h2>

    <p>HTML</p>
    <progress value="85" max="100"></progress>

    <p>CSS</p>
    <progress value="75" max="100"></progress>

    <p>PHP</p>
    <progress value="70" max="100"></progress>

    <p>Python</p>
    <progress value="65" max="100"></progress>
    <section id="projeler" style="padding:50px 20px; text-align:center;">
    <h2>Projelerim</h2>

    <h3>Kişisel Portföy</h3>
    <p>Kendimi tanıttığım kişisel web sitesi.</p>

    <h3>Veritabanı Projesi</h3>
    <p>MySQL ile veritabanı yönetimi.</p>

    <h3>Python Uygulamaları</h3>
    <p>Python ile temel programlama uygulamaları.</p>
</section>
</section>
<section id="iletisim" style="padding:50px 20px; text-align:center;">
    <h2>Benimle İletişime Geçin</h2>

    <form action="mesaj-gonder.php" method="POST"
          style="max-width:500px; margin:25px auto;">

        <input type="text" name="ad"
               placeholder="Adınız Soyadınız" required>

        <input type="email" name="email"
               placeholder="E-posta adresiniz" required>

        <input type="text" name="konu"
               placeholder="Mesaj konusu" required>

        <textarea name="mesaj"
                  placeholder="Mesajınızı yazın"
                  required></textarea>

        <button type="submit">Mesaj Gönder</button>
    </form>
</section>

<style>
#iletisim input,
#iletisim textarea {
    width:100%;
    padding:12px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:6px;
}

#iletisim textarea {
    height:120px;
}

#iletisim button {
    background:#8b6f58;
    color:white;
    padding:12px 25px;
    border:0;
    border-radius:6px;
    cursor:pointer;
}
/* GENEL TASARIM */
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f5f0e8;
    color: #333;
    line-height: 1.7;
}

/* ÜST BAŞLIK */
header {
    background: #3b2d25;
    color: #fff;
    padding: 45px 20px;
    text-align: center;
}

/* MENÜ */
nav {
    background: #80634f;
    padding: 16px;
    position: sticky;
    top: 0;
    z-index: 10;
}

nav a {
    color: white;
    text-decoration: none;
    margin: 0 15px;
    font-weight: bold;
}

nav a:hover {
    color: #f0d7b5;
}

/* BÖLÜMLER */
section {
    padding: 45px 25px;
    margin: 25px auto;
    max-width: 1000px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.07);
}

/* BAŞLIKLAR */
h2 {
    color: #76543e;
    margin-bottom: 20px;
}

h3 {
    color: #80634f;
}

/* YETENEK ÇUBUKLARI */
progress {
    width: 100%;
    height: 18px;
    accent-color: #80634f;
}

/* İLETİŞİM */
#iletisim input,
#iletisim textarea {
    font-family: inherit;
    font-size: 15px;
}

#iletisim button:hover {
    background: #5d4231;
}

/* TELEFON UYUMLULUĞU */
@media (max-width: 600px) {
    nav a {
        display: inline-block;
        margin: 5px;
    }

    section {
        margin: 15px;
        padding: 25px 15px;
    }
}
/* PROFİL ALANI */
.profil-resmi {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    background: #80634f;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 38px;
    font-weight: bold;
    margin: 0 auto 25px;
    border: 5px solid #e5d3c1;
}

.hero h2 {
    color: #80634f;
    font-size: 22px;
    margin-bottom: 15px;
}

.hero .button {
    display: inline-block;
    background: #80634f;
    color: white;
    padding: 12px 25px;
    border-radius: 8px;
    text-decoration: none;
}

.hero .button:hover {
    background: #5d4231;
}
</style>
</body>