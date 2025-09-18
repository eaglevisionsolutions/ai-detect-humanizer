<?php
// app/controllers/ApiKeyController.php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/ApiKey.php';

class ApiKeyController extends BaseController {
    public function createKey() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            $this->jsonResponse(['error' => 'Not authenticated'], 401);
        }
        $input = json_decode(file_get_contents('php://input'), true);
        $key_name = $input['key_name'] ?? 'Default Key';
        $permissions = $input['permissions'] ?? json_encode(['detect', 'humanize']);
        $rate_limit_per_hour = $input['rate_limit_per_hour'] ?? 1000;
        $api_key = bin2hex(random_bytes(32));
        $api_key_hash = password_hash($api_key, PASSWORD_BCRYPT);
        $api_key_preview = substr($api_key, -8);
        $apiKeyModel = new ApiKey();
        $success = $apiKeyModel->create($_SESSION['user_id'], $key_name, $api_key_hash, $api_key_preview, $permissions, $rate_limit_per_hour);
        if ($success) {
            $this->jsonResponse(['success' => true, 'api_key' => $api_key, 'preview' => $api_key_preview]);
        } else {
            $this->jsonResponse(['error' => 'API key creation failed'], 500);
        }
    }

    public function listKeys() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            $this->jsonResponse(['error' => 'Not authenticated'], 401);
        }
        $apiKeyModel = new ApiKey();
        $keys = $apiKeyModel->findByUserId($_SESSION['user_id']);
        $this->jsonResponse(['success' => true, 'api_keys' => $keys]);
    }
}
