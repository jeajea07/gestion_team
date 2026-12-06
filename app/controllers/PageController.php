<?php
class PageController
{
    private static function show($view, $layout, $data)
    {
        Flight::render($view, $data, 'content');
        Flight::render($layout, $data);
    }

    private static function guestOnly()
    {
        if ((new AuthService())->currentUser()) {
            Flight::redirect(Flight::get('config')['home']);
            return false;
        }
        return true;
    }

    public static function home()
    {
        $user = (new AuthService())->currentUser();
        Flight::redirect($user ? Flight::get('config')['home'] : '/login');
    }

    public static function login()
    {
        if (self::guestOnly()) {
            self::show('auth/login', 'layouts/auth', ['title' => 'Connexion']);
        }
    }

    public static function register()
    {
        if (self::guestOnly()) {
            self::show('auth/register', 'layouts/auth', [
                'title' => 'Créer un compte',
                'departments' => (new DepartmentRepository())->available(),
                'positions' => (new PositionRepository())->all(),
            ]);
        }
    }

    public static function forgot()
    {
        if (self::guestOnly()) {
            self::show('auth/forgot', 'layouts/auth', ['title' => 'Mot de passe oublié']);
        }
    }

    public static function reset()
    {
        if (self::guestOnly()) {
            $token = Flight::request()->query->token ?? '';
            self::show('auth/reset', 'layouts/auth', ['title' => 'Nouveau mot de passe', 'token' => $token]);
        }
    }

    public static function members()
    {
        $user = (new AuthService())->currentUser();
        if (!$user) {
            Flight::redirect('/login');
            return;
        }
        self::show('members', 'layouts/app', [
            'title' => 'Membres',
            'active' => 'members',
            'user' => $user,
            'positions' => (new PositionRepository())->all(),
        ]);
    }
}
