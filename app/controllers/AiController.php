<?php
// app/controllers/AiController.php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../services/AiDetectionService.php';
require_once __DIR__ . '/../services/HumanizationService.php';
require_once __DIR__ . '/../middleware/RateLimitMiddleware.php';

class AiController extends BaseController {
    public function detect() {
        $headers = getallheaders();
        $apiKey = $headers['Authorization'] ?? '';
        $apiKey = str_replace('Bearer ', '', $apiKey);
        $apiKeyData = RateLimitMiddleware::check($apiKey, 'DETECT');
        $input = json_decode(file_get_contents('php://input'), true);
        if (!isset($input['text'])) {
            $this->jsonResponse(['error' => 'Text required'], 400);
        }
        $service = new AiDetectionService();
        $result = $service->detect($input['text']);
        $this->jsonResponse(['success' => true, 'data' => $result]);
    }

    public function humanize() {
        $headers = getallheaders();
        $apiKey = $headers['Authorization'] ?? '';
        $apiKey = str_replace('Bearer ', '', $apiKey);
        $apiKeyData = RateLimitMiddleware::check($apiKey, 'HUMANIZE');
        $input = json_decode(file_get_contents('php://input'), true);
        if (!isset($input['text'])) {
            $this->jsonResponse(['error' => 'Text required'], 400);
        }
        $level = $input['level'] ?? 'medium';
        $service = new HumanizationService();
        $result = $service->humanize($input['text'], $level);
        $this->jsonResponse(['success' => true, 'data' => $result]);
    }
}
