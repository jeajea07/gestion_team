<?php
class UserRepository
{
    private $db;
    private $columns = "u.id, u.department_id, u.position_id, u.first_name, u.last_name, CONCAT(u.first_name, ' ', u.last_name) AS name, u.email, p.name AS position, u.role, d.name AS department_name";
    private $from = 'FROM users u LEFT JOIN departments d ON d.id = u.department_id LEFT JOIN positions p ON p.id = u.position_id';

    private $filter = "WHERE u.role <> 'admin' AND (? = 0 OR u.department_id = ?) AND (CONCAT(u.first_name, ' ', u.last_name) LIKE ? OR u.email LIKE ? OR p.name LIKE ?)";
    private $sorts = [
        'team' => 'd.name ASC, u.role ASC, u.last_name ASC, u.first_name ASC',
        'name' => 'u.last_name ASC, u.first_name ASC',
        'position' => 'p.name ASC, u.last_name ASC, u.first_name ASC',
    ];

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

    public function listUsers($departmentId, $search, $sort, $limit, $offset)
    {
        $order = $this->sorts[$sort] ?? $this->sorts['team'];
        $limit = (int) $limit;
        $offset = (int) $offset;
        $stmt = $this->db->prepare("SELECT {$this->columns} {$this->from} {$this->filter} ORDER BY {$order} LIMIT {$limit} OFFSET {$offset}");
        $stmt->execute($this->filterParams($departmentId, $search));
        return $stmt->fetchAll();
    }

    public function countUsers($departmentId, $search)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) {$this->from} {$this->filter}");
        $stmt->execute($this->filterParams($departmentId, $search));
        return (int) $stmt->fetchColumn();
    }

    private function filterParams($departmentId, $search)
    {
        $like = '%' . $search . '%';
        return [$departmentId, $departmentId, $like, $like, $like];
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

    public function updateName($id, $firstName, $lastName)
    {
        $stmt = $this->db->prepare('UPDATE users SET first_name = ?, last_name = ? WHERE id = ?');
        $stmt->execute([$firstName, $lastName, $id]);
    }

    public function setRole($id, $role)
    {
        $stmt = $this->db->prepare('UPDATE users SET role = ? WHERE id = ?');
        $stmt->execute([$role, $id]);
    }

    public function demoteChefs($departmentId, $exceptId)
    {
        $stmt = $this->db->prepare("UPDATE users SET role = 'membre' WHERE department_id = ? AND role = 'chef' AND id <> ?");
        $stmt->execute([$departmentId, $exceptId]);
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
