<?php
class UserRepository
{
    private $db;
    private $columns = "u.id, u.department_id, u.position_id, u.first_name, u.last_name, CONCAT(u.first_name, ' ', u.last_name) AS name, u.email, p.name AS position, u.role, d.name AS department_name";
    private $from = 'FROM users u JOIN departments d ON d.id = u.department_id JOIN positions p ON p.id = u.position_id';

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare("SELECT {$this->columns} {$this->from} WHERE u.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function findByEmail($email)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function findInDepartment($id, $departmentId)
    {
        $stmt = $this->db->prepare("SELECT {$this->columns} {$this->from} WHERE u.id = ? AND u.department_id = ?");
        $stmt->execute([$id, $departmentId]);
        return $stmt->fetch() ?: null;
    }

    public function listByDepartment($departmentId, $search)
    {
        $like = '%' . $search . '%';
        $stmt = $this->db->prepare("SELECT {$this->columns} {$this->from} WHERE u.department_id = ? AND (CONCAT(u.first_name, ' ', u.last_name) LIKE ? OR u.email LIKE ? OR p.name LIKE ?) ORDER BY u.role ASC, u.last_name ASC, u.first_name ASC");
        $stmt->execute([$departmentId, $like, $like, $like]);
        return $stmt->fetchAll();
    }

    public function emailTaken($email, $exceptId = 0)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?');
        $stmt->execute([$email, $exceptId]);
        return $stmt->fetchColumn() > 0;
    }

    public function create($data)
    {
        $stmt = $this->db->prepare('INSERT INTO users (department_id, position_id, first_name, last_name, email, password_hash, role) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['department_id'],
            $data['position_id'],
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['password_hash'],
            $data['role'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare('UPDATE users SET first_name = ?, last_name = ?, email = ?, position_id = ? WHERE id = ?');
        $stmt->execute([$data['first_name'], $data['last_name'], $data['email'], $data['position_id'], $id]);
    }

    public function updatePassword($id, $hash)
    {
        $stmt = $this->db->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $stmt->execute([$hash, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
    }
}
