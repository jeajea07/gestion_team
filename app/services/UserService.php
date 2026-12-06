<?php
class UserService
{
    private $users;
    private $positions;
    private $departments;
    private $audit;

    public function __construct()
    {
        $this->users = new UserRepository();
        $this->positions = new PositionRepository();
        $this->departments = new DepartmentRepository();
        $this->audit = new AuditRepository();
    }

    public function list($actor, $query)
    {
        $departmentId = $actor['role'] === 'admin' ? (int) ($query['team'] ?? 0) : (int) $actor['department_id'];
        $search = trim($query['q'] ?? '');
        $perPage = min(50, max(1, (int) ($query['per_page'] ?? 12)));
        $total = $this->users->countUsers($departmentId, $search);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($pages, max(1, (int) ($query['page'] ?? 1)));

        return [
            'users' => $this->users->listUsers($departmentId, $search, $query['sort'] ?? 'team', $perPage, ($page - 1) * $perPage),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ];
    }

    public function create($actor, $data)
    {
        $clean = $this->validate($data);
        $departmentId = $this->departmentFor($actor, $data);

        if ($this->users->emailTaken($clean['email'])) {
            throw new AppException('Veuillez corriger les champs signalés.', 422, ['email' => 'Cette adresse e-mail est déjà utilisée.']);
        }

        $temporary = bin2hex(random_bytes(5));
        $id = $this->users->create($clean + [
            'department_id' => $departmentId,
            'password_hash' => password_hash($temporary, PASSWORD_DEFAULT),
            'role' => 'membre',
        ]);

        MailService::send(
            $clean['email'],
            'Votre compte a été créé',
            'Mot de passe temporaire : ' . $temporary
        );
        $this->audit->log($actor, 'user.create', 'user', $id, $clean['email']);

        return ['user' => $this->users->findById($id), 'temporaryPassword' => $temporary];
    }

    public function update($actor, $id, $data)
    {
        $this->findOrFail($actor, $id);
        $clean = $this->validate($data);
        if ($this->users->emailTaken($clean['email'], $id)) {
            throw new AppException('Veuillez corriger les champs signalés.', 422, ['email' => 'Cette adresse e-mail est déjà utilisée.']);
        }

        $this->users->update($id, $clean);
        $this->audit->log($actor, 'user.update', 'user', $id, $clean['email']);
        return $this->users->findById($id);
    }

    public function updateProfile($user, $data)
    {
        $first = trim($data['first_name'] ?? '');
        $last = trim($data['last_name'] ?? '');
        $errors = [];

        if ($first === '' || mb_strlen($first) > 100) {
            $errors['first_name'] = 'Le prénom est obligatoire (100 caractères maximum).';
        }
        if ($last === '' || mb_strlen($last) > 100) {
            $errors['last_name'] = 'Le nom est obligatoire (100 caractères maximum).';
        }
        if ($errors) {
            throw new AppException('Veuillez corriger les champs signalés.', 422, $errors);
        }

        $this->users->updateName($user['id'], $first, $last);
        return $this->users->findById($user['id']);
    }

    public function delete($actor, $id)
    {
        $target = $this->findOrFail($actor, $id);
        if ((int) $actor['id'] === $id) {
            throw new AppException('Vous ne pouvez pas supprimer votre propre compte.', 422);
        }

        $this->users->delete($id);
        $this->audit->log($actor, 'user.delete', 'user', $id, $target['name'] . ' (' . $target['email'] . ')');
    }

    public function assignRole($admin, $id, $role)
    {
        if (!in_array($role, ['chef', 'membre'], true)) {
            throw new AppException('Rôle invalide.', 422);
        }
        $target = $this->users->findById($id);
        if (!$target || $target['role'] === 'admin') {
            throw new AppException('Membre introuvable.', 404);
        }
        if ((int) $admin['id'] === $id) {
            throw new AppException('Vous ne pouvez pas modifier votre propre rôle.', 422);
        }

        $db = Flight::db();
        $db->beginTransaction();
        try {
            if ($role === 'chef') {
                $this->users->demoteChefs($target['department_id'], $id);
            }
            $this->users->setRole($id, $role);
            $db->commit();
        } catch (Throwable $error) {
            $db->rollBack();
            throw $error;
        }

        $this->audit->log($admin, 'user.role', 'user', $id, $target['name'] . ' : ' . $role);
        return $this->users->findById($id);
    }

    private function findOrFail($actor, $id)
    {
        $user = $actor['role'] === 'admin'
            ? $this->users->findById($id)
            : $this->users->findInDepartment($id, $actor['department_id']);

        if (!$user || $user['role'] === 'admin') {
            throw new AppException('Membre introuvable.', 404);
        }
        if ($actor['role'] === 'membre' && $user['role'] === 'chef') {
            throw new AppException('Action non autorisée.', 403);
        }
        return $user;
    }

    private function departmentFor($actor, $data)
    {
        if ($actor['role'] !== 'admin') {
            return (int) $actor['department_id'];
        }
        $id = (int) ($data['department_id'] ?? 0);
        if (!$this->departments->exists($id)) {
            throw new AppException('Veuillez corriger les champs signalés.', 422, ['department_id' => 'Veuillez choisir une équipe.']);
        }
        return $id;
    }

    private function validate($data)
    {
        $clean = [
            'first_name' => trim($data['first_name'] ?? ''),
            'last_name' => trim($data['last_name'] ?? ''),
            'email' => strtolower(trim($data['email'] ?? '')),
            'position_id' => (int) ($data['position_id'] ?? 0),
        ];
        $errors = [];

        if ($clean['first_name'] === '' || mb_strlen($clean['first_name']) > 100) {
            $errors['first_name'] = 'Le prénom est obligatoire (100 caractères maximum).';
        }
        if ($clean['last_name'] === '' || mb_strlen($clean['last_name']) > 100) {
            $errors['last_name'] = 'Le nom est obligatoire (100 caractères maximum).';
        }
        if (!filter_var($clean['email'], FILTER_VALIDATE_EMAIL) || strlen($clean['email']) > 150) {
            $errors['email'] = 'Adresse e-mail invalide.';
        }
        if (!$this->positions->exists($clean['position_id'])) {
            $errors['position_id'] = 'Veuillez choisir un poste.';
        }
        if ($errors) {
            throw new AppException('Veuillez corriger les champs signalés.', 422, $errors);
        }
        return $clean;
    }
}
