<?php

$host = "localhost";
$dbname = "kisisel-portfolyo";
$username = "root";
$password = "";

try {
    $db = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );


} catch (PDOException $e) {
    die("Bağlantı hatası: " . $e->getMessage());
}

?>