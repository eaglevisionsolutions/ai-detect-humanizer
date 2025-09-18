require_once __DIR__ . '/../controllers/AiController.php';
    case $uri === '/api/detect' && $method === 'POST':
        (new AiController())->detect();
        break;
    case $uri === '/api/humanize' && $method === 'POST':
        (new AiController())->humanize();
        break;
<?php
// app/routes/web.php


require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/ApiKeyController.php';

// Simple router logic (to be expanded)
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

switch (true) {
    case $uri === '/api/auth/register' && $method === 'POST':
        (new AuthController())->register();
        break;
    case $uri === '/api/auth/login' && $method === 'POST':
        (new AuthController())->login();
        break;
    case $uri === '/api/dev/api-keys' && $method === 'POST':
        (new ApiKeyController())->createKey();
        break;
    case $uri === '/api/dev/api-keys' && $method === 'GET':
        (new ApiKeyController())->listKeys();
        break;
    // ...add other routes here
    default:
        http_response_code(404);
        echo json_encode(['error' => 'Not Found']);
        break;
}
