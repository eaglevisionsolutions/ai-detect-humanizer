<?php
// app/controllers/AuthController.php


require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends BaseController {
    public function register() {
        session_start();
        $input = json_decode(file_get_contents('php://input'), true);
        if (!isset($input['email'], $input['password'])) {
            $this->jsonResponse(['error' => 'Email and password required'], 400);
        }
        $user = new User();
        if ($user->findByEmail($input['email'])) {
            $this->jsonResponse(['error' => 'Email already registered'], 409);
        }
        $passwordHash = password_hash($input['password'], PASSWORD_BCRYPT);
        $userId = $user->create($input['email'], $passwordHash);
        if ($userId) {
            $_SESSION['user_id'] = $userId;
            $this->jsonResponse(['success' => true, 'user_id' => $userId]);
        } else {
            $this->jsonResponse(['error' => 'Registration failed'], 500);
        }
    }

    public function login() {
        session_start();
        $input = json_decode(file_get_contents('php://input'), true);
        if (!isset($input['email'], $input['password'])) {
            $this->jsonResponse(['error' => 'Email and password required'], 400);
        }
        $user = new User();
        $userData = $user->findByEmail($input['email']);
        if (!$userData || !password_verify($input['password'], $userData['password_hash'])) {
            $this->jsonResponse(['error' => 'Invalid credentials'], 401);
        }
        $_SESSION['user_id'] = $userData['id'];
        $this->jsonResponse(['success' => true, 'user_id' => $userData['id']]);
    }

    public function refresh() {
        session_start();
        if (isset($_SESSION['user_id'])) {
            $this->jsonResponse(['success' => true, 'user_id' => $_SESSION['user_id']]);
        } else {
            $this->jsonResponse(['error' => 'Not authenticated'], 401);
        }
    }
}
