<?php

spl_autoload_register(function($className){
    $file = '../' . str_replace('\\', '/', $className) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

function view($route)
{
    $route = str_replace('.', '/', $route);
    if (file_exists("../app/Views/{$route}.php")) {
        require_once "../app/Views/{$route}.php";
    } else {
        echo "La vista no existe";
    }
}

require_once '../routes/web.php';

use Lib\Route;
Route::dispatch();