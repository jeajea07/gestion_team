<?php
return [
    'db' => [
        'dsn' => 'mysql:host=127.0.0.1;dbname=gestion_team;charset=utf8mb4',
        'user' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
    ],
    'home' => '/members',
    'registration_open' => true,
    'permissions' => [
        'team.update' => "Modifier les informations de l'équipe",
        'member.create' => 'Ajouter des membres',
        'member.update' => 'Modifier des membres',
        'member.delete' => 'Supprimer des membres',
    ],
    'session_lifetime' => 7200,
    'max_attempts' => 5,
    'lockout_minutes' => 15,
    'reset_minutes' => 60,
    'password_min' => 8,
    'mail_log' => __DIR__ . '/../storage/mails.log',
];
