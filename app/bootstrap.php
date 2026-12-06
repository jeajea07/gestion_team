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

function initials($name)
{
    $parts = array_slice(preg_split('/\s+/', trim($name)), 0, 2);
    return strtoupper(implode('', array_map(function ($part) {
        return mb_substr($part, 0, 1);
    }, $parts)));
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

function isApiRequest()
{
    return strpos(Flight::request()->url, '/api/') === 0;
}

function renderPage($view, $layout, $data = [])
{
    $level = ob_get_level();
    ob_start();
    try {
        Flight::render($view, $data, 'content');
        Flight::render($layout, $data);
        return ob_get_clean();
    } catch (Throwable $error) {
        while (ob_get_level() > $level) {
            ob_end_clean();
        }
        throw $error;
    }
}

function roleLabel($role)
{
    $labels = ['admin' => 'Administrateur', 'chef' => 'Chef de département', 'membre' => 'Membre'];
    return $labels[$role] ?? $role;
}

Flight::map('error', function (Throwable $error) {
    $known = $error instanceof AppException;
    if (!$known) {
        error_log($error);
    }
    $status = $known && $error->getCode() >= 400 ? $error->getCode() : 500;
    $response = Flight::response()->clearBody()->status($status);

    if (isApiRequest()) {
        $response->header('Content-Type', 'application/json')->write(json_encode([
            'message' => $known ? $error->getMessage() : 'Une erreur est survenue. Veuillez réessayer.',
            'errors' => $known ? $error->errors : [],
        ]))->send();
        return;
    }

    try {
        $html = renderPage('errors/500', 'layouts/auth', ['title' => 'Erreur']);
    } catch (Throwable $renderError) {
        $html = '<h1>Une erreur est survenue</h1>';
    }
    $response->write($html)->send();
});

Flight::map('notFound', function () {
    if (isApiRequest()) {
        Flight::json(['message' => 'Ressource introuvable.', 'errors' => []], 404);
        return;
    }

    Flight::response()->status(404)->write(renderPage('errors/404', 'layouts/auth', ['title' => 'Page introuvable']));
});
