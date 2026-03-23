<?php

namespace App\Router;

class Router
{
    public function dispatch(string $uri) : array
    {
        // Csak az útvonal részt vesszük (query string nélkül)
        $path = trim(parse_url($uri, PHP_URL_PATH), "/");

        // Részekre bontjuk az URL-t
        $parts = explode("/", $path);

        // Alapértelmezések
        //...

        return [];
    }

}