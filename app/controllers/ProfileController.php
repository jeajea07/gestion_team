<?php
class ProfileController
{
    public static function update()
    {
        $user = Guard::user();
        $updated = (new UserService())->updateProfile($user, jsonInput());
        Flight::json(['user' => $updated, 'message' => 'Profil mis à jour.']);
    }

    public static function password()
    {
        $user = Guard::user();
        $data = jsonInput();
        (new AuthService())->changePassword(
            $user,
            $data['current_password'] ?? '',
            $data['password'] ?? '',
            $data['password_confirm'] ?? '',
            Flight::request()->ip
        );
        Flight::json(['message' => 'Mot de passe modifié.']);
    }
}
