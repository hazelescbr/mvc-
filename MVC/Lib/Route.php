<?php

namespace Lib;

class Route
{
    private static $routes = [];

    public static function get($uri, $callback)
    {
        $uri = trim($uri, '/');
        self::$routes['GET'][$uri] = $callback;
    }

    public static function post($uri, $callback)
    {
        $uri = trim($uri, '/');
        self::$routes['POST'][$uri] = $callback;
    }

    public static function dispatch()
    {
        $uri = $_SERVER['REQUEST_URI'];
        $uri = str_ireplace('MVC', '', $uri);
        $uri = trim($uri, '/');
        
        $method = $_SERVER['REQUEST_METHOD'];

        foreach (self::$routes[$method] as $route => $callback) {
            if ($route == $uri) {
                if (is_callable($callback)) {
                    return $callback();
                }
                
                if (is_array($callback)) {
                    $controller = new $callback[0];
                    $action = $callback[1];
                    return $controller->$action();
                }
            }
        }

        echo "404 Not Found";
    }
}