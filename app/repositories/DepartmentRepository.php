<?php
class DepartmentRepository
{
    private $db;
    private $free = "NOT EXISTS (SELECT 1 FROM users u WHERE u.department_id = d.id AND u.role = 'chef')";

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function available()
    {
        return $this->db->query("SELECT d.id, d.name FROM departments d WHERE {$this->free} ORDER BY d.name")->fetchAll();
    }

    public function isAvailable($id)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM departments d WHERE d.id = ? AND {$this->free}");
        $stmt->execute([$id]);
        return $stmt->fetchColumn() > 0;
    }
}
