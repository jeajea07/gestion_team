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

    public static function chef()
    {
        $user = self::user();
        if ($user['role'] !== 'chef') {
            throw new AppException('Action non autorisée.', 403);
        }
        return $user;
    }
}
