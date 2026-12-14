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
        </form>
    </section>
</body>
</html>
