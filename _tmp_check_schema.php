<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=t-opps;port=3306', 'root', '');
    $stmt = $pdo->query("SHOW COLUMNS FROM patient_profiles");
    $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols as $c) {
        echo $c['Field'] . ' | ' . $c['Type'] . PHP_EOL;
    }
    echo PHP_EOL . "Index list:" . PHP_EOL;
    $stmt2 = $pdo->query("SHOW INDEX FROM patient_profiles");
    $indexes = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    foreach ($indexes as $i) {
        echo $i['Key_name'] . ' | ' . $i['Column_name'] . PHP_EOL;
    }
} catch (Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
}
