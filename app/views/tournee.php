<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tournee Moto</title>
</head>
<body>
    <?php require_once __DIR__ . '/components/nav.php'; ?>
    <h1>Formulaire de Creation de Tournee</h1>

    <section>
        <h2>Saisie d'une tournee</h2>
        <form method="post">
            <label for="debut">Date et heure de début</label>
            <input type="datetime-local" id="debut" name="debut" required>
            <br>

            <label for="fin">Date et heure de fin</label>
            <input type="datetime-local" id="fin" name="fin" required>
            <br>

            <label for="recette">Montant de la recette (frais de livraison encaissés)</label>
            <input type="number" id="recette" name="recette" min="0" step="0.01" required>
            <br>

            <label for="carburant">Montant du carburant</label>
            <input type="number" id="carburant" name="carburant" min="0" step="0.01" required>
            <br>
        </form>
    </section>
</body>
</html>
