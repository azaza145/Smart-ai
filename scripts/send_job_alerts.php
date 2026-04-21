<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\DB;
use App\Services\EmailService;

// Load environment variables if not loaded
if (file_exists(dirname(__DIR__) . '/.env')) {
    $env = parse_ini_file(dirname(__DIR__) . '/.env');
    foreach ($env as $k => $v) {
        $_ENV[$k] = $v;
    }
}

// Ensure running via CLI
if (php_sapi_name() !== 'cli') {
    die("This script can only be run from the command line.");
}

try {
    $pdo = DB::getInstance();
    
    // We fetch recommendations with score > 0.60 (60% match minimum)
    $minScore = 0.60;
    
    // We inner join with candidates and jobs
    $sql = "
        SELECT 
            c.id AS candidate_id, c.email, c.prenom, c.nom,
            j.id AS job_id, j.title, 
            r.score
        FROM recommendations r
        JOIN candidates c ON r.candidate_id = c.id
        JOIN jobs j ON r.job_id = j.id
        WHERE r.score >= ? 
          AND c.email IS NOT NULL AND c.email != ''
          AND (c.email_consent IS NULL OR c.email_consent = 1)
        ORDER BY c.id, r.score DESC
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$minScore]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($results)) {
        echo "No high-scoring matches found to alert.\n";
        exit(0);
    }
    
    // Group by candidate
    $alerts = [];
    foreach ($results as $row) {
        $cid = $row['candidate_id'];
        if (!isset($alerts[$cid])) {
            $alerts[$cid] = [
                'email' => $row['email'],
                'name' => trim($row['prenom'] . ' ' . $row['nom']),
                'jobs' => []
            ];
        }
        
        // Limit to top 5 jobs per candidate
        if (count($alerts[$cid]['jobs']) < 5) {
            $alerts[$cid]['jobs'][] = [
                'title' => $row['title'],
                'score' => $row['score']
            ];
        }
    }
    
    $emailService = new EmailService();
    $sentCount = 0;
    
    foreach ($alerts as $cid => $alertData) {
        echo "Sending job alert to {$alertData['email']} ({$alertData['name']}) with " . count($alertData['jobs']) . " jobs...\n";
        
        $success = $emailService->sendJobRecommendations(
            $alertData['email'],
            $alertData['name'],
            $alertData['jobs']
        );
        
        if ($success) {
            $sentCount++;
            echo " - Success!\n";
        } else {
            echo " - Failed to send.\n";
        }
    }
    
    echo "Completed! Sent $sentCount job alerts.\n";
    
} catch (\Exception $e) {
    echo "Error running job alerts script: " . $e->getMessage() . "\n";
    exit(1);
}
