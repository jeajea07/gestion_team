<?php
class PageController
{
    private static function show($view, $layout, $data)
    {
        Flight::response()->write(renderPage($view, $layout, $data));
    }

    private static function guestOnly()
    {
        $user = (new AuthService())->currentUser();
        if ($user) {
            Flight::redirect(Guard::home($user));
            return false;
        }
        return true;
    }

    private static function requireUser()
    {
        $user = (new AuthService())->currentUser();
        if (!$user) {
            Flight::redirect('/login');
        }
        return $user;
    }

    private static function forbidden($user)
    {
        $html = renderPage('errors/403', 'layouts/app', [
            'title' => 'Accès refusé',
            'active' => '',
            'user' => $user,
            'scripts' => [],
        ]);
        Flight::response()->status(403)->write($html);
    }

    public static function home()
    {
        $user = (new AuthService())->currentUser();
        Flight::redirect($user ? Guard::home($user) : '/login');
    }

    public static function login()
    {
        if (self::guestOnly()) {
            self::show('auth/login', 'layouts/auth', [
                'title' => 'Connexion',
                'registration' => Flight::get('config')['registration_open'],
            ]);
        }
    }

    public static function register()
    {
        if (!Flight::get('config')['registration_open']) {
            Flight::redirect('/login');
            return;
        }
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
        $user = self::requireUser();
        if (!$user) {
            return;
        }
        self::show('members', 'layouts/app', [
            'title' => 'Membres',
            'active' => 'members',
            'user' => $user,
            'permissions' => Guard::permissions($user),
            'positions' => (new PositionRepository())->all(),
            'teams' => $user['role'] === 'admin' ? (new DepartmentRepository())->all() : [],
            'scripts' => ['members.js'],
        ]);
    }

    public static function teams()
    {
        $user = self::requireUser();
        if (!$user) {
            return;
        }
        if ($user['role'] !== 'admin') {
            self::forbidden($user);
            return;
        }
        self::show('teams', 'layouts/app', [
            'title' => 'Équipes',
            'active' => 'teams',
            'user' => $user,
            'scripts' => ['team-form.js', 'teams.js'],
        ]);
    }

    public static function roles()
    {
        $user = self::requireUser();
        if (!$user) {
            return;
        }
        if ($user['role'] !== 'admin') {
            self::forbidden($user);
            return;
        }
        self::show('roles', 'layouts/app', [
            'title' => 'Rôles et permissions',
            'active' => 'roles',
            'user' => $user,
            'scripts' => ['roles.js'],
        ]);
    }

    public static function department()
    {
        $user = self::requireUser();
        if (!$user) {
            return;
        }
        if ($user['role'] === 'admin') {
            Flight::redirect('/teams');
            return;
        }
        self::show('department', 'layouts/app', [
            'title' => 'Mon département',
            'active' => 'department',
            'user' => $user,
            'permissions' => Guard::permissions($user),
            'team' => (new DepartmentRepository())->find($user['department_id']),
            'members' => (new UserService())->list($user, ['per_page' => 50, 'sort' => 'team'])['users'],
            'scripts' => ['team-form.js', 'department.js'],
        ]);
    }

    public static function profile()
    {
        $user = self::requireUser();
        if (!$user) {
            return;
        }
        self::show('profile', 'layouts/app', [
            'title' => 'Profil',
            'active' => '',
            'user' => $user,
            'scripts' => ['profile.js'],
        ]);
    }
}
