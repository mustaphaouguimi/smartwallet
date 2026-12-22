<?php

$dsn = 'mysql:host=127.0.0.1;port=3309;dbname=smartwallet_db;charset=utf8mb4';

try {
    $pdo = new PDO($dsn, 'root', 'root', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);


} catch (PDOException $e) {
    die("Connexion impossible : " . $e->getMessage());
}
