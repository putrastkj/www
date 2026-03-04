<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Database.php';

use App\Core\Database;

try {
    $db = Database::getInstance()->getConnection();
    $sql = file_get_contents(__DIR__ . '/../schema.sql');

    // We need to execute statements one by one if there are multiple or use exec for the whole thing
    // Using exec for simplicity here, but be careful with multi-query if needed.
    $db->exec($sql);

    echo "Database initialized successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
