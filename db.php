<?php
$host = "localhost";
$user = "root";
$pass = "241940104";           // Чиний phpMyAdmin нууц үг хоосон бол хоосон үлдээнэ
$db   = "garagdb";    // Дээр үүсгэсэн DB нэр

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database holbogdsongui: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>