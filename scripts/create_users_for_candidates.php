<?php
/**
 * Create user accounts for all candidates that don't have one.
 * Run from terminal: docker exec -it smartrecruit-php php scripts/create_users_for_candidates.php
 */
require_once __DIR__ . '/../vendor/autoload.php';

$envPath = dirname(__DIR__) . '/.env';
if (is_file($envPath)) {
    App\Core\DB::loadEnv($envPath);
}
App\Core\DB::loadEnv(dirname(__DIR__) . '/env.example');
foreach (['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASS'] as $k) {
    if (getenv($k) !== false && getenv($k) !== '') {
        $_ENV[$k] = getenv($k);
    }
}

$pdo = App\Core\DB::getInstance();

echo "Fetching candidates...\n";
$stmt = $pdo->query("SELECT id, prenom, nom, email FROM candidates WHERE user_id IS NULL");
$candidates = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($candidates)) {
    echo "No new candidates to process.\n";
    exit(0);
}

echo "Processing " . count($candidates) . " candidates...\n";

// We set a default password for all imported users
$defaultPasswordStr = 'password123';
$defaultPasswordHash = password_hash($defaultPasswordStr, PASSWORD_DEFAULT);

$userInsert = $pdo->prepare("INSERT INTO users (name, email, password_hash, role, status) VALUES (?, ?, ?, 'candidate', 'active')");
$candidateUpdate = $pdo->prepare("UPDATE candidates SET user_id = ? WHERE id = ?");

$pdo->beginTransaction();
try {
    $count = 0;
    foreach ($candidates as $c) {
        $name = trim(($c['prenom'] ?? '') . ' ' . ($c['nom'] ?? ''));
        if (empty($name)) {
            $name = 'Candidate';
        }

        // Check if user already exists
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$c['email']]);
        $existingUserId = $check->fetchColumn();

        if ($existingUserId) {
            $userId = $existingUserId;
        } else {
            $userInsert->execute([$name, $c['email'], $defaultPasswordHash]);
            $userId = $pdo->lastInsertId();
            $count++;
        }
        
        $candidateUpdate->execute([$userId, $c['id']]);
    }
    $pdo->commit();
    echo "Successfully created $count new users and linked all candidates.\n";
    echo "They can now login with their email and the default password: $defaultPasswordStr\n";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Failed: " . $e->getMessage() . "\n";
    exit(1);
}
