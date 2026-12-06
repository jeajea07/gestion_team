<?php
class AuthService
{
    private $users;
    private $departments;
    private $positions;
    private $resets;
    private $attempts;
    private $config;

    public function __construct()
    {
        $this->users = new UserRepository();
        $this->departments = new DepartmentRepository();
        $this->positions = new PositionRepository();
        $this->resets = new PasswordResetRepository();
        $this->attempts = new LoginAttemptRepository();
        $this->config = Flight::get('config');
    }

    public function register($data)
    {
        if (!$this->config['registration_open']) {
            throw new AppException("Les inscriptions sont fermées. Contactez l'administrateur.", 403);
        }

        $first = trim($data['first_name'] ?? '');
        $last = trim($data['last_name'] ?? '');
        $departmentId = (int) ($data['department_id'] ?? 0);
        $positionId = (int) ($data['position_id'] ?? 0);
        $email = strtolower(trim($data['email'] ?? ''));
        $errors = [];

        if ($first === '' || mb_strlen($first) > 100) {
            $errors['first_name'] = 'Le prénom est obligatoire (100 caractères maximum).';
        }
        if ($last === '' || mb_strlen($last) > 100) {
            $errors['last_name'] = 'Le nom est obligatoire (100 caractères maximum).';
        }
        if (!$this->departments->isAvailable($departmentId)) {
            $errors['department_id'] = 'Veuillez choisir un département disponible.';
        }
        if (!$this->positions->exists($positionId)) {
            $errors['position_id'] = 'Veuillez choisir un poste.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $errors['email'] = 'Adresse e-mail invalide.';
        }
        $errors += $this->passwordErrors($data['password'] ?? '', $data['password_confirm'] ?? '');

        if (!isset($errors['email']) && $this->users->emailTaken($email)) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }
        if ($errors) {
            throw new AppException('Veuillez corriger les champs signalés.', 422, $errors);
        }

        $userId = $this->users->create([
            'department_id' => $departmentId,
            'position_id' => $positionId,
            'first_name' => $first,
            'last_name' => $last,
            'email' => $email,
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => 'chef',
        ]);

        $this->startSession($userId);
        return $this->users->findById($userId);
    }

    public function login($email, $password, $ip)
    {
        $email = strtolower(trim($email));

        if ($this->tooManyAttempts($email, $ip)) {
            throw new AppException('Trop de tentatives. Réessayez dans quelques minutes.', 429);
        }

        $user = $this->users->findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->attempts->add($email, $ip);
            throw new AppException('E-mail ou mot de passe incorrect.', 401);
        }

        $this->attempts->clear($email, $ip);
        $this->startSession((int) $user['id']);
        return $this->users->findById((int) $user['id']);
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
    }

    public function currentUser()
    {
        if (empty($_SESSION['user_id'])) {
            return null;
        }
        if (time() - ($_SESSION['last_activity'] ?? 0) > $this->config['session_lifetime']) {
            $this->logout();
            return null;
        }
        $_SESSION['last_activity'] = time();
        return $this->users->findById($_SESSION['user_id']);
    }

    public function forgot($email, $ip)
    {
        if ($this->tooManyAttempts('forgot', $ip)) {
            return;
        }
        $this->attempts->add('forgot', $ip);

        $user = $this->users->findByEmail(strtolower(trim($email)));
        if (!$user) {
            return;
        }

        $token = bin2hex(random_bytes(32));
        $this->resets->deleteForUser($user['id']);
        $this->resets->create($user['id'], hash('sha256', $token), $this->config['reset_minutes']);

        $request = Flight::request();
        $link = $request->scheme . '://' . $request->host . rtrim($request->base, '/') . '/reset-password?token=' . $token;
        MailService::send(
            $user['email'],
            'Réinitialisation du mot de passe',
            'Ce lien est valable ' . $this->config['reset_minutes'] . " minutes :\n" . $link
        );
    }

    public function reset($token, $password, $confirm)
    {
        $reset = $this->resets->findValid(hash('sha256', $token));
        if (!$reset) {
            throw new AppException('Ce lien est invalide ou a expiré.', 400);
        }

        $errors = $this->passwordErrors($password, $confirm);
        if ($errors) {
            throw new AppException('Veuillez corriger les champs signalés.', 422, $errors);
        }

        $this->users->updatePassword($reset['user_id'], password_hash($password, PASSWORD_DEFAULT));
        $this->resets->markUsed($reset['id']);
    }

    public function changePassword($user, $current, $password, $confirm, $ip)
    {
        $key = 'pwd' . $user['id'];
        if ($this->tooManyAttempts($key, $ip)) {
            throw new AppException('Trop de tentatives. Réessayez dans quelques minutes.', 429);
        }

        $row = $this->users->findByEmail($user['email']);
        if (!$row || !password_verify($current, $row['password_hash'])) {
            $this->attempts->add($key, $ip);
            throw new AppException('Veuillez corriger les champs signalés.', 422, ['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        $errors = $this->passwordErrors($password, $confirm);
        if (!$errors && $password === $current) {
            $errors['password'] = "Le nouveau mot de passe doit être différent de l'actuel.";
        }
        if ($errors) {
            throw new AppException('Veuillez corriger les champs signalés.', 422, $errors);
        }

        $this->attempts->clear($key, $ip);
        $this->users->updatePassword($user['id'], password_hash($password, PASSWORD_DEFAULT));
        session_regenerate_id(true);
    }

    private function tooManyAttempts($key, $ip)
    {
        return $this->attempts->countRecent($key, $ip, $this->config['lockout_minutes']) >= $this->config['max_attempts'];
    }

    private function passwordErrors($password, $confirm)
    {
        $errors = [];
        if (strlen($password) < $this->config['password_min'] || strlen($password) > 72) {
            $errors['password'] = 'Le mot de passe doit contenir entre ' . $this->config['password_min'] . ' et 72 caractères.';
        } elseif ($password !== $confirm) {
            $errors['password_confirm'] = 'Les mots de passe ne correspondent pas.';
        }
        return $errors;
    }

    private function startSession($userId)
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['last_activity'] = time();
    }
}
