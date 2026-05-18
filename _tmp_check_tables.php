<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=t-opps;port=3306', 'root', '');
    $rs = $pdo->query("SHOW TABLES");
    while ($row = $rs->fetch(PDO::FETCH_NUM)) {
        echo $row[0] . PHP_EOL;
    }
} catch (Throwable $e) {
    echo $e->getMessage() . PHP_EOL;
}
