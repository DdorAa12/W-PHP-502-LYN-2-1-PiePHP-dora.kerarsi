<?php

class Router
{
    private static $routes;
    public static function connect($url, $route)
    {
        self::$routes[$url] = $route;
    }
    public static function get($url)
    {
        if ($url === null) {
            $url = '/';
        } elseif (isset(self::$routes[$url])) {
            return self::$routes[$url];
        } else {
            return 'error 404: not found';
        }
    }
}