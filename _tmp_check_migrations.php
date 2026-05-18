<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=t-opps;port=3306', 'root', '');
    
    echo "=== MIGRATIONS TABLE ===" . PHP_EOL;
    $stmt = $pdo->query("SELECT migration, batch FROM migrations ORDER BY id");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        echo $r['migration'] . '  [batch=' . $r['batch'] . ']' . PHP_EOL;
    }
    
    echo PHP_EOL . "=== PATIENT_PROFILES COLUMNS ===" . PHP_EOL;
    $stmt2 = $pdo->query("SHOW COLUMNS FROM patient_profiles");
    foreach ($stmt2->fetchAll(PDO::FETCH_ASSOC) as $c) {
        echo $c['Field'] . ' | ' . $c['Type'] . PHP_EOL;
    }
} catch (Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
}
