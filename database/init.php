<?php

try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=livraison_moto;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erreur connexion DB : ' . $e->getMessage());
}
