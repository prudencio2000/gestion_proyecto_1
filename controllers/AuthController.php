<?php

namespace Controllers;
use MVC\Router; // <- Aquí importas la clase correcta

class AuthController {
     public static function login(Router $router) {
           $respuesta = [   // ✅ corregido
        "status" => "ok",
        "mensaje" => "Todo funciona correctamente"
    ];

    $router->render('Response', [
        'respuesta' => $respuesta  // pasa el array, no JSON
    ]);
    }
}