<?php
class PermissionService
{
    private $permissions;
    private $catalog;
    private $audit;

    public function __construct()
    {
        $this->permissions = new PermissionRepository();
        $this->audit = new AuditRepository();
        $this->catalog = Flight::get('config')['permissions'];
    }

    public function overview()
    {
        $catalog = [];
        foreach ($this->catalog as $code => $label) {
            $catalog[] = ['code' => $code, 'label' => $label];
        }
        return [
            'catalog' => $catalog,
            'roles' => [
                'chef' => $this->permissions->forRole('chef'),
                'membre' => $this->permissions->forRole('membre'),
            ],
        ];
    }

    public function update($admin, $role, $codes)
    {
        if (!in_array($role, ['chef', 'membre'], true)) {
            throw new AppException('Rôle inconnu.', 404);
        }
        $valid = array_values(array_intersect(array_unique((array) $codes), array_keys($this->catalog)));
        $this->permissions->replaceForRole($role, $valid);
        $this->audit->log($admin, 'permissions.update', 'role', null, $role . ' : ' . implode(', ', $valid));
    }
}
