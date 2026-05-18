<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$pdo = new PDO('mysql:host=127.0.0.1;dbname=t-opps;port=3306', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Simulate what the update migration does: would dropColumn('full_name') cause error?
$hasFullName = $pdo->query("SHOW COLUMNS FROM patient_profiles WHERE Field='full_name'")->rowCount() > 0;
echo "full_name exists: " . ($hasFullName ? "YES" : "NO") . PHP_EOL;

// What the migration also tries to add
$colsToAdd = ['date_of_birth','age','gender','educational_level','country','religion','tribe','marital_status','occupation','veo','region','lga','residence','next_of_kin_name','next_of_kin_phone','next_of_kin_relationship'];
foreach ($colsToAdd as $col) {
    $exists = $pdo->query("SHOW COLUMNS FROM patient_profiles WHERE Field='$col'")->rowCount() > 0;
    echo "$col already exists: " . ($exists ? "YES (would skip)" : "NO (needs adding)") . PHP_EOL;
}
