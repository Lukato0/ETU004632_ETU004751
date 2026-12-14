<?php
$pdo = Flight::db();

$parJour = $pdo->query("
    SELECT
        DATE(t.debut) AS jour,
        m.immatriculation,
        CONCAT(m.marque, ' ', m.modele) AS moto,
        l.nom AS livreur,
        SUM(d.distance_km) AS km_effectues,
        SUM(t.recette) AS montant_recette,
        SUM(t.carburant) AS montant_carburant,
        SUM(t.recette - t.carburant) AS benefice
    FROM tournees t
    JOIN motos m ON m.id = t.moto_id
    JOIN livreurs l ON l.id = t.livreur_id
    JOIN distances_depot_zone d ON d.depot_id = t.depot_id AND d.zone_id = t.zone_id
    GROUP BY DATE(t.debut), m.id, m.immatriculation, m.marque, m.modele, l.id, l.nom
    ORDER BY jour ASC, m.immatriculation ASC
")->fetchAll();

$beneficeParMoto = $pdo->query("
    SELECT
        m.immatriculation,
        CONCAT(m.marque, ' ', m.modele) AS moto,
        SUM(t.recette) AS total_recette,
        SUM(t.carburant) AS total_carburant,
        SUM(t.recette - t.carburant) AS total_benefice
    FROM tournees t
    JOIN motos m ON m.id = t.moto_id
    GROUP BY m.id, m.immatriculation, m.marque, m.modele
    ORDER BY total_benefice DESC
")->fetchAll();

$beneficeParJour = $pdo->query("
    SELECT
        DATE(t.debut) AS jour,
        SUM(t.recette) AS total_recette,
        SUM(t.carburant) AS total_carburant,
        SUM(t.recette - t.carburant) AS total_benefice
    FROM tournees t
    GROUP BY DATE(t.debut)
    ORDER BY jour ASC
")->fetchAll();

$tourneesRentables = $pdo->query("
    SELECT
        DATE(t.debut) AS jour,
        t.id AS tournee_id,
        m.immatriculation,
        l.nom AS livreur,
        dep.nom AS depot,
        z.nom AS zone,
        d.distance_km,
        t.recette,
        t.carburant,
        (t.recette - t.carburant) AS benefice
    FROM tournees t
    JOIN motos m ON m.id = t.moto_id
    JOIN livreurs l ON l.id = t.livreur_id
    JOIN depots dep ON dep.id = t.depot_id
    JOIN zones_livraison z ON z.id = t.zone_id
    JOIN distances_depot_zone d ON d.depot_id = t.depot_id AND d.zone_id = t.zone_id
    WHERE (t.recette - t.carburant) = (
        SELECT MAX(t2.recette - t2.carburant)
        FROM tournees t2
        WHERE DATE(t2.debut) = DATE(t.debut)
    )
    ORDER BY jour ASC, t.id ASC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bénéfices et rentabilité</title>
</head>
<body>
    <?php require_once __DIR__ . '/components/nav.php'; ?>
    <h1>Bénéfices et rentabilité</h1>

    <h2>1. Liste par jour des motos et du livreur correspondant</h2>
    <table>
        <tr>
            <th>Jour</th>
            <th>Moto</th>
            <th>Immatriculation</th>
            <th>Livreur</th>
            <th>Kilomètres effectués</th>
            <th>Montant recette (Ar)</th>
            <th>Montant carburant (Ar)</th>
            <th>Bénéfice (Ar)</th>
        </tr>
        <?php foreach ($parJour as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['jour']) ?></td>
            <td><?= htmlspecialchars($row['moto']) ?></td>
            <td><?= htmlspecialchars($row['immatriculation']) ?></td>
            <td><?= htmlspecialchars($row['livreur']) ?></td>
            <td><?= htmlspecialchars($row['km_effectues']) ?></td>
            <td><?= htmlspecialchars($row['montant_recette']) ?></td>
            <td><?= htmlspecialchars($row['montant_carburant']) ?></td>
            <td><?= htmlspecialchars($row['benefice']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>2. Total du montant bénéfice par moto</h2>
    <table>
        <tr>
            <th>Moto</th>
            <th>Immatriculation</th>
            <th>Total recette (Ar)</th>
            <th>Total carburant (Ar)</th>
            <th>Total bénéfice (Ar)</th>
        </tr>
        <?php foreach ($beneficeParMoto as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['moto']) ?></td>
            <td><?= htmlspecialchars($row['immatriculation']) ?></td>
            <td><?= htmlspecialchars($row['total_recette']) ?></td>
            <td><?= htmlspecialchars($row['total_carburant']) ?></td>
            <td><?= htmlspecialchars($row['total_benefice']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>3. Total du montant bénéfice par jour</h2>
    <table>
        <tr>
            <th>Jour</th>
            <th>Total recette (Ar)</th>
            <th>Total carburant (Ar)</th>
            <th>Total bénéfice (Ar)</th>
        </tr>
        <?php foreach ($beneficeParJour as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['jour']) ?></td>
            <td><?= htmlspecialchars($row['total_recette']) ?></td>
            <td><?= htmlspecialchars($row['total_carburant']) ?></td>
            <td><?= htmlspecialchars($row['total_benefice']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>4. Tournées les plus rentables par jour</h2>
    <table>
        <tr>
            <th>Jour</th>
            <th>Tournée</th>
            <th>Moto</th>
            <th>Livreur</th>
            <th>Dépôt</th>
            <th>Zone</th>
            <th>Km</th>
            <th>Recette (Ar)</th>
            <th>Carburant (Ar)</th>
            <th>Bénéfice (Ar)</th>
        </tr>
        <?php foreach ($tourneesRentables as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['jour']) ?></td>
            <td><?= htmlspecialchars($row['tournee_id']) ?></td>
            <td><?= htmlspecialchars($row['immatriculation']) ?></td>
            <td><?= htmlspecialchars($row['livreur']) ?></td>
            <td><?= htmlspecialchars($row['depot']) ?></td>
            <td><?= htmlspecialchars($row['zone']) ?></td>
            <td><?= htmlspecialchars($row['distance_km']) ?></td>
            <td><?= htmlspecialchars($row['recette']) ?></td>
            <td><?= htmlspecialchars($row['carburant']) ?></td>
            <td><?= htmlspecialchars($row['benefice']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
