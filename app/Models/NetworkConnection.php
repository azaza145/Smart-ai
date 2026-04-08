<?php

namespace App\Models;

use App\Core\DB;

class NetworkConnection
{
    public static function createTable(): void
    {
        $pdo = DB::getInstance();
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS candidate_connections (
                id INT AUTO_INCREMENT PRIMARY KEY,
                follower_id INT NOT NULL,
                followed_id INT NOT NULL,
                status VARCHAR(20) DEFAULT 'connected',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_connection (follower_id, followed_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
    }

    public static function connect(int $followerId, int $followedId): bool
    {
        if ($followerId === $followedId) return false;
        try {
            $pdo = DB::getInstance();
            $stmt = $pdo->prepare("INSERT INTO candidate_connections (follower_id, followed_id, status) VALUES (?, ?, 'connected') ON DUPLICATE KEY UPDATE status='connected'");
            return $stmt->execute([$followerId, $followedId]);
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function disconnect(int $followerId, int $followedId): bool
    {
        $pdo = DB::getInstance();
        $stmt = $pdo->prepare("DELETE FROM candidate_connections WHERE follower_id = ? AND followed_id = ?");
        return $stmt->execute([$followerId, $followedId]);
    }

    public static function getConnectedCandidates(int $candidateId): array
    {
        $pdo = DB::getInstance();
        // Return details of candidates the current candidate is connected to
        $stmt = $pdo->prepare("
            SELECT c.*, u.email as email_contact 
            FROM candidates c
            JOIN users u ON c.user_id = u.id
            JOIN candidate_connections cc ON c.id = cc.followed_id
            WHERE cc.follower_id = ? AND cc.status = 'connected'
        ");
        $stmt->execute([$candidateId]);
        return $stmt->fetchAll();
    }
    
    public static function getSuggestedCandidates(int $candidateId, int $limit = 6): array
    {
        $pdo = DB::getInstance();
        // Get candidates that the user is NOT already following and is not themselves
        $stmt = $pdo->prepare("
            SELECT c.*, u.email as email_contact 
            FROM candidates c
            JOIN users u ON c.user_id = u.id
            WHERE c.id != ? 
            AND c.id NOT IN (
                SELECT followed_id FROM candidate_connections WHERE follower_id = ?
            )
            ORDER BY RAND() LIMIT " . (int)$limit . "
        ");
        $stmt->execute([$candidateId, $candidateId]);
        return $stmt->fetchAll();
    }
    
    public static function isConnected(int $followerId, int $followedId): bool
    {
        $pdo = DB::getInstance();
        $stmt = $pdo->prepare("SELECT 1 FROM candidate_connections WHERE follower_id = ? AND followed_id = ? AND status = 'connected'");
        $stmt->execute([$followerId, $followedId]);
        return (bool)$stmt->fetchColumn();
    }
}
