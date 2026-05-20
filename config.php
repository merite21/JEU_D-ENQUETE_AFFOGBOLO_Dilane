<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$database = "jeu_enquete";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Adresse qui recevra les mails
$adminEmail = "affogbolodilanemerite@gmail.com";
?>