<?php
require_once __DIR__ . '/../config/database.php';
$pdo = getDatabaseConnection();
$tables = ['users', 'lost_items', 'found_items', 'claims', 'password_resets'];
foreach ($tables as $table) {
    echo "TABLE: $table\n";
    $stmt = $pdo->query("SHOW COLUMNS FROM $table");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        echo $r['Field'] . ': ' . $r['Type'] . "\n";
    }
    echo "\n";
}
