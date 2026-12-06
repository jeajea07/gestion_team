<?php
class TeamService
{
    private $teams;
    private $audit;

    public function __construct()
    {
        $this->teams = new DepartmentRepository();
        $this->audit = new AuditRepository();
    }

    public function list()
    {
        return $this->teams->all();
    }

    public function create($actor, $data)
    {
        $clean = $this->validate($data, 0);
        $id = $this->teams->create($clean);
        $this->audit->log($actor, 'team.create', 'team', $id, $clean['name']);
        return $this->teams->find($id);
    }

    public function update($actor, $id, $data)
    {
        $this->findOrFail($id);
        if ($actor['role'] !== 'admin' && (int) $actor['department_id'] !== $id) {
            throw new AppException('Action non autorisée.', 403);
        }

        $clean = $this->validate($data, $id);
        $this->teams->update($id, $clean);
        $this->audit->log($actor, 'team.update', 'team', $id, $clean['name']);
        return $this->teams->find($id);
    }

    public function delete($actor, $id)
    {
        $team = $this->findOrFail($id);
        if ($this->teams->countMembers($id) > 0) {
            throw new AppException('Cette équipe contient encore des membres. Retirez-les avant de la supprimer.', 409);
        }
        $this->teams->delete($id);
        $this->audit->log($actor, 'team.delete', 'team', $id, $team['name']);
    }

    private function findOrFail($id)
    {
        $team = $this->teams->find($id);
        if (!$team) {
            throw new AppException('Équipe introuvable.', 404);
        }
        return $team;
    }

    private function validate($data, $exceptId)
    {
        $clean = [
            'name' => trim($data['name'] ?? ''),
            'location' => trim($data['location'] ?? ''),
            'description' => trim($data['description'] ?? ''),
        ];
        $errors = [];

        if ($clean['name'] === '') {
            $errors['name'] = "Le nom de l'équipe est obligatoire.";
        } elseif (mb_strlen($clean['name']) > 100) {
            $errors['name'] = 'Le nom ne doit pas dépasser 100 caractères.';
        } elseif ($this->teams->nameTaken($clean['name'], $exceptId)) {
            $errors['name'] = 'Une équipe porte déjà ce nom.';
        }
        if (mb_strlen($clean['location']) > 100) {
            $errors['location'] = 'La localisation ne doit pas dépasser 100 caractères.';
        }
        if ($errors) {
            throw new AppException('Veuillez corriger les champs signalés.', 422, $errors);
        }
        return $clean;
    }
}
