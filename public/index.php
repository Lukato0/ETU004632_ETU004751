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

// ── start ───────────────────────────────────────────────────────────────────────────
Flight::start();
