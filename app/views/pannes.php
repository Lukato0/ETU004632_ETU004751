<?php
$pdo = Flight::db();

$motos = $pdo->query("SELECT id, immatriculation, CONCAT(marque, ' ', modele) AS nom FROM motos ORDER BY immatriculation")->fetchAll();
$pannes = $pdo->query("
    SELECT p.id, m.immatriculation, CONCAT(m.marque, ' ', m.modele) AS moto, p.debut, p.fin, p.description
    FROM pannes_moto p
    JOIN motos m ON m.id = p.moto_id
    ORDER BY p.debut DESC
")->fetchAll();

$date = $_GET['date'] ?? date('Y-m-d');

$stmt = $pdo->prepare("
    SELECT m.id, m.immatriculation, CONCAT(m.marque, ' ', m.modele) AS moto
    FROM motos m
    WHERE m.active = TRUE
      AND NOT EXISTS (
          SELECT 1 FROM pannes_moto p
          WHERE p.moto_id = m.id
            AND p.debut <= :date_fin
            AND COALESCE(p.fin, '9999-12-31 23:59:59') >= :date_debut
      )
    ORDER BY m.immatriculation
");
$stmt->execute(['date_debut' => $date . ' 00:00:00', 'date_fin' => $date . ' 23:59:59']);
$motosDisponibles = $stmt->fetchAll();

$tauxPannes = $pdo->query("
    WITH RECURSIVE months AS (
        SELECT DATE_FORMAT(MIN(debut), '%Y-%m-01') AS month_start FROM pannes_moto
        UNION ALL
        SELECT month_start + INTERVAL 1 MONTH
        FROM months
        WHERE month_start < (SELECT DATE_FORMAT(COALESCE(MAX(fin), CURDATE()), '%Y-%m-01') FROM pannes_moto)
    )
    SELECT
        DATE_FORMAT(m.month_start, '%Y-%m') AS mois,
        mo.immatriculation,
        CONCAT(mo.marque, ' ', mo.modele) AS moto,
        ROUND(SUM(
            TIMESTAMPDIFF(SECOND,
                GREATEST(p.debut, m.month_start),
                LEAST(COALESCE(p.fin, NOW()), m.month_start + INTERVAL 1 MONTH)
            ) / 86400
        ), 2) AS jours_panne,
        ROUND(SUM(
            TIMESTAMPDIFF(SECOND,
                GREATEST(p.debut, m.month_start),
                LEAST(COALESCE(p.fin, NOW()), m.month_start + INTERVAL 1 MONTH)
            ) / 86400
        ) / 25 * 100, 2) AS taux_pourcent
    FROM months m
    JOIN pannes_moto p
        ON p.debut < (m.month_start + INTERVAL 1 MONTH)
       AND COALESCE(p.fin, NOW()) > m.month_start
    JOIN motos mo ON mo.id = p.moto_id
    GROUP BY m.month_start, mo.id, mo.immatriculation, mo.marque, mo.modele
    ORDER BY m.month_start ASC, mo.immatriculation ASC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Pannes et disponibilité</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 30px; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        th { background: #eee; }
        form { margin-bottom: 20px; }
        label { display: inline-block; width: 180px; margin-top: 6px; }
        input, select { padding: 4px; margin-top: 6px; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/components/nav.php'; ?>
    <h1>Pannes et disponibilité</h1>

    <h2>Saisie d'une période de panne</h2>
    <form method="post" action="/pannes">
        <div>
            <label>Moto</label>
            <select name="moto_id" required>
                <?php foreach ($motos as $m): ?>
                    <option value="<?= (int)$m['id'] ?>"><?= htmlspecialchars($m['immatriculation'] . ' - ' . $m['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Début</label>
            <input type="datetime-local" name="debut" required>
        </div>
        <div>
            <label>Fin (laisser vide si en cours)</label>
            <input type="datetime-local" name="fin">
        </div>
        <div>
            <label>Description</label>
            <input type="text" name="description" size="40">
        </div>
        <div style="margin-top:10px;">
            <button type="submit">Enregistrer la panne</button>
        </div>
    </form>

    <h3>Pannes enregistrées</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Moto</th>
            <th>Immatriculation</th>
            <th>Début</th>
            <th>Fin</th>
            <th>Description</th>
        </tr>
        <?php foreach ($pannes as $p): ?>
        <tr>
            <td><?= (int)$p['id'] ?></td>
            <td><?= htmlspecialchars($p['moto']) ?></td>
            <td><?= htmlspecialchars($p['immatriculation']) ?></td>
            <td><?= htmlspecialchars($p['debut']) ?></td>
            <td><?= htmlspecialchars((string)$p['fin']) ?></td>
            <td><?= htmlspecialchars((string)$p['description']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>1. Motos disponibles à une date donnée</h2>
    <form method="get" action="/pannes">
        <label>Date</label>
        <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" required>
        <button type="submit">Voir</button>
    </form>
    <table>
        <tr>
            <th>Immatriculation</th>
            <th>Moto</th>
        </tr>
        <?php foreach ($motosDisponibles as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['immatriculation']) ?></td>
            <td><?= htmlspecialchars($m['moto']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>2. Taux de pannes par mois et par moto (base 25 jours/mois)</h2>
    <table>
        <tr>
            <th>Mois</th>
            <th>Moto</th>
            <th>Immatriculation</th>
            <th>Jours de panne</th>
            <th>Taux (%)</th>
        </tr>
        <?php foreach ($tauxPannes as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['mois']) ?></td>
            <td><?= htmlspecialchars($row['moto']) ?></td>
            <td><?= htmlspecialchars($row['immatriculation']) ?></td>
            <td><?= htmlspecialchars($row['jours_panne']) ?></td>
            <td><?= htmlspecialchars($row['taux_pourcent']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
