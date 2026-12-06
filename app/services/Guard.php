<?php
class Guard
{
    public static function user()
    {
        $user = (new AuthService())->currentUser();
        if (!$user) {
            throw new AppException('Veuillez vous connecter.', 401);
        }
        return $user;
    }

    public static function admin()
    {
        $user = self::user();
        if ($user['role'] !== 'admin') {
            throw new AppException('Action non autorisée.', 403);
        }
        return $user;
    }

    public static function can($permission)
    {
        $user = self::user();
        if (!in_array($permission, self::permissions($user), true)) {
            throw new AppException('Action non autorisée.', 403);
        }
        return $user;
    }

    public static function permissions($user)
    {
        if ($user['role'] === 'admin') {
            return array_keys(Flight::get('config')['permissions']);
        }
        return (new PermissionRepository())->forRole($user['role']);
    }

    public static function home($user)
    {
        return $user['role'] === 'admin' ? '/teams' : Flight::get('config')['home'];
    }
}
