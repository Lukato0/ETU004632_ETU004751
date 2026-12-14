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

    <?php require_once __DIR__ . '/components/nav.php'; ?>

    <h1>Coopérative de livraison à moto</h1>
    <p>Statut connexion base : <?= htmlspecialchars($dbStatus) ?></p>
    <p><a href="/benefices">Bénéfices &amp; rentabilité</a> | <a href="/pannes">Pannes &amp; disponibilité</a></p>
</body>
</html>
