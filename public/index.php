<?php
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

// ── db ───────────────────────────────────────────────────────────────────────────
$db = require __DIR__ . '/../app/config/database.php';
$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $db['host'], $db['port'], $db['dbname'], $db['charset']);
Flight::register('db', 'PDO', [$dsn, $db['user'], $db['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]]);

// ── route ───────────────────────────────────────────────────────────────────────────
// ── accueil ──────────────────────────────
Flight::route('/', function () { Flight::redirect('/accueil'); });
Flight::route('/accueil', function () { Flight::render('accueil'); });
Flight::route('/benefices', function () { Flight::render('list'); });

// ── tournee ──────────────────────────────
Flight::route('/tournee', function () { Flight::render('tournee'); });

// ── pannes ───────────────────────────────
Flight::route('GET /pannes', function () { Flight::render('pannes'); });
Flight::route('POST /pannes', function () {
    $pdo = Flight::db();
    $fin = $_POST['fin'] !== '' ? str_replace('T', ' ', $_POST['fin']) : null;
    $stmt = $pdo->prepare("INSERT INTO pannes_moto (moto_id, debut, fin, description) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $_POST['moto_id'],
        str_replace('T', ' ', $_POST['debut']),
        $fin,
        $_POST['description']
    ]);
    Flight::redirect('/pannes');
});

// ── start ───────────────────────────────────────────────────────────────────────────
Flight::start();
