<?php
class UserController
{
    public static function index()
    {
        $me = Guard::user();
        Flight::json((new UserService())->list($me, Flight::request()->query->getData()));
    }

    public static function store()
    {
        $actor = Guard::can('member.create');
        Flight::json((new UserService())->create($actor, jsonInput()), 201);
    }

    public static function update($id)
    {
        $actor = Guard::can('member.update');
        $user = (new UserService())->update($actor, (int) $id, jsonInput());
        Flight::json(['user' => $user]);
    }

    public static function destroy($id)
    {
        $actor = Guard::can('member.delete');
        (new UserService())->delete($actor, (int) $id);
        Flight::json(['message' => 'Membre supprimé.']);
    }

    public static function role($id)
    {
        $admin = Guard::admin();
        $data = jsonInput();
        $user = (new UserService())->assignRole($admin, (int) $id, $data['role'] ?? '');
        $label = $user['role'] === 'chef' ? 'chef de ' . $user['department_name'] : 'simple membre';
        Flight::json(['user' => $user, 'message' => $user['name'] . ' est maintenant ' . $label . '.']);
    }
}
