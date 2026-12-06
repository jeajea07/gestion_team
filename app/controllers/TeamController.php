<?php
class TeamController
{
    public static function index()
    {
        Guard::admin();
        Flight::json(['teams' => (new TeamService())->list()]);
    }

    public static function store()
    {
        $admin = Guard::admin();
        $team = (new TeamService())->create($admin, jsonInput());
        Flight::json(['team' => $team], 201);
    }

    public static function update($id)
    {
        $actor = Guard::can('team.update');
        $team = (new TeamService())->update($actor, (int) $id, jsonInput());
        Flight::json(['team' => $team]);
    }

    public static function destroy($id)
    {
        $admin = Guard::admin();
        (new TeamService())->delete($admin, (int) $id);
        Flight::json(['message' => 'Équipe supprimée.']);
    }
}
