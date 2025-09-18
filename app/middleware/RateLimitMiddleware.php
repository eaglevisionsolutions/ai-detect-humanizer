<?php
// app/middleware/RateLimitMiddleware.php

require_once __DIR__ . '/../models/ApiKey.php';

class RateLimitMiddleware {
    public static function check($api_key_hash, $endpoint) {
        $apiKeyModel = new ApiKey();
        $apiKey = $apiKeyModel->findByKeyHash($api_key_hash);
        if (!$apiKey || !$apiKey['is_active']) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid or inactive API key']);
            exit;
        }
        // Check rate limit (hourly)
        $db = $apiKeyModel->db;
        $stmt = $db->prepare('SELECT COUNT(*) as cnt FROM api_usage WHERE api_key_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)');
        $stmt->execute([$apiKey['id']]);
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['cnt'];
        if ($count >= $apiKey['rate_limit_per_hour']) {
            http_response_code(429);
            echo json_encode(['error' => 'Rate limit exceeded']);
            exit;
        }
        // Log usage
        $stmt = $db->prepare('INSERT INTO api_usage (api_key_id, endpoint, characters_processed) VALUES (?, ?, ?)');
        $stmt->execute([$apiKey['id'], $endpoint, 0]);
        return $apiKey;
    }
}
