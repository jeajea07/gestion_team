<?php
class PasswordResetRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function create($userId, $tokenHash, $minutes)
    {
        $stmt = $this->db->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ? MINUTE))');
        $stmt->execute([$userId, $tokenHash, $minutes]);
    }

    public function deleteForUser($userId)
    {
        $stmt = $this->db->prepare('DELETE FROM password_resets WHERE user_id = ?');
        $stmt->execute([$userId]);
    }

    public function findValid($tokenHash)
    {
        $stmt = $this->db->prepare('SELECT * FROM password_resets WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()');
        $stmt->execute([$tokenHash]);
        return $stmt->fetch() ?: null;
    }

    public function markUsed($id)
    {
        $stmt = $this->db->prepare('UPDATE password_resets SET used_at = NOW() WHERE id = ?');
        $stmt->execute([$id]);
    }
}
