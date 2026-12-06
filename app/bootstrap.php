<?php
require __DIR__ . '/../vendor/autoload.php';

spl_autoload_register(function ($class) {
    foreach (['controllers', 'services', 'repositories'] as $folder) {
        $file = __DIR__ . '/' . $folder . '/' . $class . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function jsonInput()
{
    $data = json_decode(Flight::request()->getBody(), true);
    return is_array($data) ? $data : [];
}

$config = require __DIR__ . '/config.php';

Flight::set('config', $config);
Flight::set('flight.views.path', __DIR__ . '/views');

Flight::register('db', 'PDO', [
    $config['db']['dsn'],
    $config['db']['user'],
    $config['db']['password'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ],
]);

session_name('team_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']),
]);
session_start();

Flight::view()->set('base', rtrim(Flight::request()->base, '/'));

Flight::map('error', function (Throwable $error) {
    if ($error instanceof AppException) {
        Flight::json(['message' => $error->getMessage(), 'errors' => $error->errors], $error->getCode());
        return;
    }
    error_log($error);
    Flight::json(['message' => 'Une erreur est survenue. Veuillez réessayer.'], 500);
});
