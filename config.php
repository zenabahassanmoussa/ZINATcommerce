<?php
session_start();

$host = 'localhost';
$dbname = 'ecommerce';
$username = 'zeynab';
$password = 'zenaba2004';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion: " . $e->getMessage());
}

function isAdmin() {
    return isset($_SESSION['admin']) && $_SESSION['admin'] === true;
}

function isClient() {
    return isset($_SESSION['client_id']);
}
?>