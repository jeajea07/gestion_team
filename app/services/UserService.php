<?php
class UserService
{
    private $users;
    private $positions;

    public function __construct()
    {
        $this->users = new UserRepository();
        $this->positions = new PositionRepository();
    }

    public function list($me, $search)
    {
        return $this->users->listByDepartment($me['department_id'], trim($search));
    }

    public function create($chef, $data)
    {
        $clean = $this->validate($data);
        if ($this->users->emailTaken($clean['email'])) {
            throw new AppException('Veuillez corriger les champs signalés.', 422, ['email' => 'Cette adresse e-mail est déjà utilisée.']);
        }

        $temporary = bin2hex(random_bytes(5));
        $id = $this->users->create($clean + [
            'department_id' => $chef['department_id'],
            'password_hash' => password_hash($temporary, PASSWORD_DEFAULT),
            'role' => 'membre',
        ]);

        MailService::send(
            $clean['email'],
            'Votre compte a été créé',
            'Mot de passe temporaire : ' . $temporary
        );

        return ['user' => $this->users->findById($id), 'temporaryPassword' => $temporary];
    }

    public function update($chef, $id, $data)
    {
        $this->findOrFail($chef, $id);
        $clean = $this->validate($data);
        if ($this->users->emailTaken($clean['email'], $id)) {
            throw new AppException('Veuillez corriger les champs signalés.', 422, ['email' => 'Cette adresse e-mail est déjà utilisée.']);
        }

        $this->users->update($id, $clean);
        return $this->users->findById($id);
    }

    public function delete($chef, $id)
    {
        $this->findOrFail($chef, $id);
        if ((int) $chef['id'] === $id) {
            throw new AppException('Vous ne pouvez pas supprimer votre propre compte.', 422);
        }
        $this->users->delete($id);
    }

    private function findOrFail($chef, $id)
    {
        $user = $this->users->findInDepartment($id, $chef['department_id']);
        if (!$user) {
            throw new AppException('Membre introuvable.', 404);
        }
        return $user;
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

        if ($clean['first_name'] === '') {
            $errors['first_name'] = 'Le prénom est obligatoire.';
        }
        if ($clean['last_name'] === '') {
            $errors['last_name'] = 'Le nom est obligatoire.';
        }
        if (!filter_var($clean['email'], FILTER_VALIDATE_EMAIL)) {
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
