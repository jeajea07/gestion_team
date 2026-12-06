<?php
class AuditRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function log($actor, $action, $targetType, $targetId, $details = '')
    {
        $stmt = $this->db->prepare('INSERT INTO audit_logs (actor_id, action, target_type, target_id, details) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$actor['id'] ?? null, $action, $targetType, $targetId, mb_substr($details, 0, 255)]);
    }
}
