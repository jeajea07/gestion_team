<?php
class PositionRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function all()
    {
        return $this->db->query('SELECT id, name FROM positions ORDER BY name')->fetchAll();
    }

    public function exists($id)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM positions WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetchColumn() > 0;
    }
}
