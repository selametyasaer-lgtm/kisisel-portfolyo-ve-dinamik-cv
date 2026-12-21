<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ad = trim($_POST["ad"]);
    $email = trim($_POST["email"]);
    $konu = trim($_POST["konu"]);
    $mesaj = trim($_POST["mesaj"]);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Geçerli bir e-posta adresi girin.");
    }

    $sql = "INSERT INTO mesajlar (ad, email, konu, mesaj)
            VALUES (:ad, :email, :konu, :mesaj)";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        ":ad" => $ad,
        ":email" => $email,
        ":konu" => $konu,
        ":mesaj" => $mesaj
    ]);

    echo "Mesajınız başarıyla gönderildi!";
}
?>