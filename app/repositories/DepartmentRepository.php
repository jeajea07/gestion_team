<?php
class DepartmentRepository
{
    private $db;
    private $free = "NOT EXISTS (SELECT 1 FROM users u WHERE u.department_id = d.id AND u.role = 'chef')";
    private $select = "SELECT d.id, d.name, d.description, d.location,
        (SELECT COUNT(*) FROM users u WHERE u.department_id = d.id) AS members_count,
        (SELECT CONCAT(u.first_name, ' ', u.last_name) FROM users u WHERE u.department_id = d.id AND u.role = 'chef' LIMIT 1) AS chef_name
        FROM departments d";

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function all()
    {
        return $this->db->query($this->select . ' ORDER BY d.name')->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare($this->select . ' WHERE d.id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function exists($id)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM departments WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetchColumn() > 0;
    }

    public function nameTaken($name, $exceptId = 0)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM departments WHERE name = ? AND id <> ?');
        $stmt->execute([$name, $exceptId]);
        return $stmt->fetchColumn() > 0;
    }

    public function create($data)
    {
        $stmt = $this->db->prepare('INSERT INTO departments (name, description, location) VALUES (?, ?, ?)');
        $stmt->execute([$data['name'], $data['description'], $data['location']]);
        return (int) $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare('UPDATE departments SET name = ?, description = ?, location = ? WHERE id = ?');
        $stmt->execute([$data['name'], $data['description'], $data['location'], $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM departments WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function countMembers($id)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE department_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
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
