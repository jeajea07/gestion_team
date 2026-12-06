<?php
class PermissionRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function forRole($role)
    {
        $stmt = $this->db->prepare('SELECT permission FROM role_permissions WHERE role = ?');
        $stmt->execute([$role]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function replaceForRole($role, $permissions)
    {
        $this->db->beginTransaction();
        try {
            $delete = $this->db->prepare('DELETE FROM role_permissions WHERE role = ?');
            $delete->execute([$role]);
            $insert = $this->db->prepare('INSERT INTO role_permissions (role, permission) VALUES (?, ?)');
            foreach ($permissions as $permission) {
                $insert->execute([$role, $permission]);
            }
            $this->db->commit();
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }
}
