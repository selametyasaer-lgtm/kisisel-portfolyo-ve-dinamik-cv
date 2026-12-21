<?php
require_once "db.php";

$sorgu = $db->query("SELECT * FROM kisiler LIMIT 1");
$kisi = $sorgu->fetch(PDO::FETCH_ASSOC);
$egitimler = $db->query("SELECT * FROM
egitim")->fetchALL(PDO::FETCH_ASSOC);
$yetenekler = $db->query("SELECT * FROM 
yetenekler")->fetchALL(PDO::FETCH_ASSOC);
$projeler = $db->query("SELECT * FROM projeler")->fetchAll(PDO::FETCH_ASSOC);

if (!$kisi) {
    die("CV bilgileri bulunamadı.");
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kişisel CV</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f0e8;
            color: #333;
            padding: 30px;
        }

        .cv {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
        }

        h1, h2 {
            color: #80634f;
        }

        h1 {
            border-bottom: 3px solid #80634f;
            padding-bottom: 15px;
        }

        .bolum {
            margin-top: 30px;
        }

        button {
            background: #80634f;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            button {
                display: none;
            }

            .cv {
                box-shadow: none;
            }
        }
    </style>
</head>

<body>

<div class="cv">

    <h1><?php echo
    htmlspecialchars($kisi["ad_soyad"]); ?></h1>
    <img src="resimler/profil.jpg.jpeg" alt="Profil Fotoğrafım"
style="width:150px; height:150px; object-fit:cover; border-radius:50%;">

    <h2>Bilgisayar Programcılığı Öğrencisi</h2>

    <div class="bolum">
        <h2>Eğitim Bilgileri</h2>
        <?php foreach ($egitimler as $egitim): ?>

<p><strong>Üniversite:</strong>
<?= htmlspecialchars($egitim["okul"]) ?></p>

<p><strong>Bölüm:</strong>
<?= htmlspecialchars($egitim["bolum"]) ?></p>

<p><strong>Başlangıç Yılı:</strong>
<?= htmlspecialchars($egitim["baslangic_yili"]) ?></p>

<p><strong>Bitiş Yılı:</strong>
<?= htmlspecialchars($egitim["bitis_yili"]) ?></p>

<?php endforeach; ?>
    </div>

    <div class="bolum">
        <h2>Teknik Yetenekler</h2>
        <ul>
    <?php foreach ($yetenekler as $yetenek): ?>
    <li style="margin-bottom:15px; list-style:none;">
        <strong><?= htmlspecialchars($yetenek["yetenek_adi"]) ?></strong>

        <div style="background:#ddd; width:100%; height:12px; border-radius:10px;">
            <div style="background:#8b6f58; width:<?= (int)$yetenek["seviye"] ?>%; height:12px; border-radius:10px;"></div>
        </div>

        <small>%<?= (int)$yetenek["seviye"] ?></small>
    </li>
<?php endforeach; ?>
</ul>
    </div>
<div class="bolum">
    <h2>Projeler</h2>

    <ul>
        <?php foreach ($projeler as $proje): ?>
            <li>
                <?= htmlspecialchars($proje["proje_adi"]) ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

    <div class="bolum">
        <h2>Kişisel Hedef</h2>
        <p>
            Yazılım ve web teknolojileri alanında kendimi
            geliştirerek yeni projeler üretmek istiyorum.
        </p>
    </div>

    <button onclick="window.print()">CV PDF İndir</button>

</div>

</body>
</html>