<?php
class UserController
{
    public static function index()
    {
        $me = Guard::user();
        $search = Flight::request()->query->q ?? '';
        Flight::json(['users' => (new UserService())->list($me, $search)]);
    }

    public static function store()
    {
        $chef = Guard::chef();
        Flight::json((new UserService())->create($chef, jsonInput()), 201);
    }

    public static function update($id)
    {
        $chef = Guard::chef();
        $user = (new UserService())->update($chef, (int) $id, jsonInput());
        Flight::json(['user' => $user]);
    }

    public static function destroy($id)
    {
        $chef = Guard::chef();
        (new UserService())->delete($chef, (int) $id);
        Flight::json(['message' => 'Membre supprimé.']);
    }
}
