<?php
Flight::route('GET /', 'PageController::home');
Flight::route('GET /login', 'PageController::login');
Flight::route('GET /register', 'PageController::register');
Flight::route('GET /forgot-password', 'PageController::forgot');
Flight::route('GET /reset-password', 'PageController::reset');
Flight::route('GET /members', 'PageController::members');
Flight::route('GET /teams', 'PageController::teams');
Flight::route('GET /roles', 'PageController::roles');
Flight::route('GET /department', 'PageController::department');
Flight::route('GET /profile', 'PageController::profile');

Flight::route('POST /api/auth/register', 'AuthController::register');
Flight::route('POST /api/auth/login', 'AuthController::login');
Flight::route('POST /api/auth/logout', 'AuthController::logout');
Flight::route('POST /api/auth/forgot', 'AuthController::forgot');
Flight::route('POST /api/auth/reset', 'AuthController::reset');
Flight::route('GET /api/auth/me', 'AuthController::me');

Flight::route('GET /api/users', 'UserController::index');
Flight::route('POST /api/users', 'UserController::store');
Flight::route('PUT /api/users/@id:[0-9]+', 'UserController::update');
Flight::route('DELETE /api/users/@id:[0-9]+', 'UserController::destroy');

Flight::route('PUT /api/users/@id:[0-9]+/role', 'UserController::role');

Flight::route('GET /api/teams', 'TeamController::index');
Flight::route('POST /api/teams', 'TeamController::store');
Flight::route('PUT /api/teams/@id:[0-9]+', 'TeamController::update');
Flight::route('DELETE /api/teams/@id:[0-9]+', 'TeamController::destroy');

Flight::route('GET /api/permissions', 'PermissionController::index');
Flight::route('PUT /api/permissions/@role:[a-z]+', 'PermissionController::update');

Flight::route('PUT /api/profile', 'ProfileController::update');
Flight::route('PUT /api/profile/password', 'ProfileController::password');
