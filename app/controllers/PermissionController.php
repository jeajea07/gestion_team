<?php
class PermissionController
{
    public static function index()
    {
        Guard::admin();
        Flight::json((new PermissionService())->overview());
    }

    public static function update($role)
    {
        $admin = Guard::admin();
        $data = jsonInput();
        (new PermissionService())->update($admin, $role, $data['permissions'] ?? []);
        Flight::json(['message' => 'Permissions enregistrées.']);
    }
}
