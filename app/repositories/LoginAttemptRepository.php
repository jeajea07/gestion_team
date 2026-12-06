<?php
class LoginAttemptRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function add($email, $ip)
    {
        $this->db->exec('DELETE FROM login_attempts WHERE attempted_at < DATE_SUB(NOW(), INTERVAL 1 DAY)');
        $stmt = $this->db->prepare('INSERT INTO login_attempts (email, ip) VALUES (?, ?)');
        $stmt->execute([$email, $ip]);
    }

    public function countRecent($email, $ip, $minutes)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM login_attempts WHERE email = ? AND ip = ? AND attempted_at > DATE_SUB(NOW(), INTERVAL ? MINUTE)');
        $stmt->execute([$email, $ip, $minutes]);
        return (int) $stmt->fetchColumn();
    }

    public function clear($email, $ip)
    {
        $stmt = $this->db->prepare('DELETE FROM login_attempts WHERE email = ? AND ip = ?');
        $stmt->execute([$email, $ip]);
    }
}
