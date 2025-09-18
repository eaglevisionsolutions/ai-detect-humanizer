<?php
// app/models/ApiKey.php

require_once __DIR__ . '/BaseModel.php';

class ApiKey extends BaseModel {
    public function create($user_id, $key_name, $api_key_hash, $api_key_preview, $permissions, $rate_limit_per_hour = 1000) {
        $stmt = $this->db->prepare('INSERT INTO api_keys (user_id, key_name, api_key_hash, api_key_preview, permissions, rate_limit_per_hour) VALUES (?, ?, ?, ?, ?, ?)');
        return $stmt->execute([$user_id, $key_name, $api_key_hash, $api_key_preview, $permissions, $rate_limit_per_hour]);
    }

    public function findByUserId($user_id) {
        $stmt = $this->db->prepare('SELECT * FROM api_keys WHERE user_id = ?');
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByKeyHash($api_key_hash) {
        $stmt = $this->db->prepare('SELECT * FROM api_keys WHERE api_key_hash = ? LIMIT 1');
        $stmt->execute([$api_key_hash]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
