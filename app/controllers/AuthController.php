<?php
class AuthController
{
    public static function register()
    {
        $user = (new AuthService())->register(jsonInput());
        Flight::json(['user' => $user, 'redirect' => Guard::home($user)], 201);
    }

    public static function login()
    {
        $data = jsonInput();
        $user = (new AuthService())->login($data['email'] ?? '', $data['password'] ?? '', Flight::request()->ip);
        Flight::json(['user' => $user, 'redirect' => Guard::home($user)]);
    }

    public static function logout()
    {
        (new AuthService())->logout();
        Flight::json(['message' => 'Vous êtes déconnecté.']);
    }

    public static function forgot()
    {
        $data = jsonInput();
        (new AuthService())->forgot($data['email'] ?? '', Flight::request()->ip);
        Flight::json(['message' => "Si cette adresse existe, un lien de réinitialisation vient d'être envoyé."]);
    }

    public static function reset()
    {
        $data = jsonInput();
        (new AuthService())->reset($data['token'] ?? '', $data['password'] ?? '', $data['password_confirm'] ?? '');
        Flight::json(['message' => 'Mot de passe modifié. Vous pouvez vous connecter.', 'redirect' => '/login']);
    }

    public static function me()
    {
        Flight::json(['user' => Guard::user()]);
    }
}
