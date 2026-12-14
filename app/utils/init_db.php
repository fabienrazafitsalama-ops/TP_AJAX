<?php
/**
 * Recrée la base MariaDB/MySQL « livraison » : php app/utils/init_db.php
 * Option --no-seed : crée seulement les tables, sans données de test.
 * (Équivalent en ligne de commande : mysql -u root -p < sql/create_tables.sql puis insert_data.sql)
 */
$ds = DIRECTORY_SEPARATOR;
require __DIR__ . '/../../vendor/autoload.php';
$app = Flight::app();
$config = require __DIR__ . '/../config/config.php';
$db = $config['database'];

$pdo = new PDO("mysql:host={$db['host']};charset=utf8mb4", $db['user'], $db['password'],
    [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION ]);

$sqlDir = __DIR__ . '/../../sql/';
$pdo->exec(file_get_contents($sqlDir . 'create_tables.sql'));
echo "Base et tables créées.\n";

if (!in_array('--no-seed', $argv, true)) {
    $pdo->exec(file_get_contents($sqlDir . 'insert_data.sql'));
    echo "Données de test insérées.\n";
}
