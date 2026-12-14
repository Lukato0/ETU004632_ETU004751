<?php
require __DIR__ . '/../database/init.php';

try {
    $pdo->query('SELECT 1');
    echo 'DB OK';
} catch (PDOException $e) {
    die('DB ERROR : ' . $e->getMessage());
}
