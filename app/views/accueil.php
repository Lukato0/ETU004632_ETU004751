<?php

try {
    Flight::db()->query('SELECT 1');
    $dbStatus = 'DB OK';
} catch (Throwable $e) {
    $dbStatus = 'DB ERROR : ' . $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Livraison Moto</title>
</head>
<body>
    <h1>Coopérative de livraison à moto</h1>
    <p>Statut connexion base : <?= htmlspecialchars($dbStatus) ?></p>
</body>
</html>
