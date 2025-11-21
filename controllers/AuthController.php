<?php

namespace Controllers;
use MVC\Router; // <- Aquí importas la clase correcta

class AuthController {
   public static function auth(Router $router) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $respuesta = self::postAuth();
        } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $respuesta = self::getAuth();
        }

        $router->render('Response', [
            'respuesta' => $respuesta 
        ]);
    }

    private static function getAuth() {
        return [
            "status" => "ok",
            "mensaje" => "Entró en GET"
        ];
    }

    private static function postAuth() {
        return [
            "status" => "ok",
            "mensaje" => "Entró en POST"
        ];
    }
}