<?php
require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\DB;

// Bootstrap basic auth/env loading if needed, or simply load env and create DB
if (file_exists(dirname(__DIR__) . '/.env')) {
    $env = parse_ini_file(dirname(__DIR__) . '/.env');
    foreach ($env as $k => $v) {
        $_ENV[$k] = $v;
    }
}

try {
    $pdo = DB::getInstance();
    $sql = "ALTER TABLE applications MODIFY COLUMN status ENUM('submitted', 'viewed', 'shortlisted', 'rejected', 'hired') NOT NULL DEFAULT 'submitted'";
    $pdo->exec($sql);
    echo "Successfully updated applications table.\n";
} catch (\Exception $e) {
    echo "Error updating table: " . $e->getMessage() . "\n";
}
