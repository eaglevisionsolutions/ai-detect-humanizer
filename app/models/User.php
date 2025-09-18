<?php
// app/models/User.php

require_once __DIR__ . '/BaseModel.php';

class User extends BaseModel {
    public function create($email, $password_hash) {
        $stmt = $this->db->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)');
        if ($stmt->execute([$email, $password_hash])) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
