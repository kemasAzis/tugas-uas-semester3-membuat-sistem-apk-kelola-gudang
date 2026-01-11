<?php
define('BASE_URL', '');

session_start();

require_once __DIR__ . '/../app/Config/database.php';
require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Core/Controller.php';
require_once __DIR__ . '/../app/Core/Model.php';
require_once __DIR__ . '/../app/Core/Middleware.php';

// Autoload Controller & Model
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../app/Controllers/' . $class . '.php',
        __DIR__ . '/../app/Models/' . $class . '.php'
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
        }
    }
});

$router = new Router();

// Auth
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@authenticate');
$router->get('/logout', 'AuthController@logout');

// Dashboard
$router->get('/dashboard', 'DashboardController@index', ['auth']);

// Barang
$router->get('/barang', 'BarangController@index', ['auth']);
$router->post('/barang/store', 'BarangController@store', ['auth']);
$router->get('/barang/delete', 'BarangController@delete', ['auth']);
$router->get('/barang/delete', 'BarangController@delete', ['auth','role:admin']);
$router->get('/barang/edit', 'BarangController@edit', ['auth']);
$router->post('/barang/update', 'BarangController@update', ['auth']);




// Transaksi
$router->get('/transaksi', 'TransaksiController@index', ['auth']);
$router->post('/transaksi/store', 'TransaksiController@store', ['auth']);

// Laporan
$router->get('/laporan', 'LaporanController@index', ['auth', 'role:admin']);
$router->get('/laporan/pdf', 'LaporanController@pdf', ['auth','role:admin']);

// user
$router->get('/user', 'UserController@index', ['auth','role:admin']);
$router->post('/user/store', 'UserController@store', ['auth','role:admin']);


$router->run();
