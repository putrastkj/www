<?php

require_once '../config/config.php';

// Simple Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;

$router = new Router();

// Routes
$router->add('GET', '', 'HomeController@index');
$router->add('GET', 'login', 'AuthController@showLogin');
$router->add('POST', 'login', 'AuthController@login');
$router->add('GET', 'register', 'AuthController@showRegister');
$router->add('POST', 'register', 'AuthController@register');
$router->add('GET', 'logout', 'AuthController@logout');

// Admin Routes
$router->add('GET', 'admin/dashboard', 'AdminController@dashboard');
$router->add('GET', 'admin/users', 'AdminController@users');
$router->add('POST', 'admin/users/approve/{id}', 'AdminController@approveUser');
$router->add('GET', 'admin/halaqah', 'AdminController@halaqah');
$router->add('POST', 'admin/halaqah', 'AdminController@addHalaqah');
$router->add('GET', 'admin/cms', 'AdminController@cms');
$router->add('GET', 'admin/export/users', 'AdminController@exportUsers');

// Santri Routes
$router->add('GET', 'santri/dashboard', 'SantriController@dashboard');
$router->add('GET', 'santri/setoran', 'SantriController@setoran');
$router->add('GET', 'santri/portfolio', 'SantriController@portfolio');
$router->add('POST', 'santri/setoran', 'SantriController@submitSetoran');

// Guru Routes
$router->add('GET', 'guru/dashboard', 'GuruController@worklist'); // Dashboard for Guru is the worklist
$router->add('GET', 'guru/worklist', 'GuruController@worklist');
$router->add('GET', 'guru/review/{id}', 'GuruController@review');
$router->add('POST', 'guru/review/{id}', 'GuruController@submitReview');
$router->add('GET', 'guru/offline', 'GuruController@offline');
$router->add('POST', 'guru/offline', 'GuruController@submitOffline');

// Chat Routes
$router->add('GET', 'chat/{id}', 'ChatController@index');
$router->add('POST', 'chat/{id}', 'ChatController@send');

// Quran Routes
$router->add('GET', 'api/quran/surah/{id}', 'QuranController@surah');
$router->add('GET', 'api/quran/surahs', 'QuranController@listSurah');

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

// Remove query string and possible subdirectory
$uri = str_replace('/hafalanku/public/', '', $uri);
$uri = str_replace('/hafalanku/', '', $uri);
$uri = trim($uri, '/');

$router->dispatch($method, $uri);
