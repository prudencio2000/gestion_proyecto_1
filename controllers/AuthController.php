<?php

namespace Controllers;

use Model\Perfil;
use MVC\Router; // <- Aquí importas la clase correcta
use Model\Usuario;

class AuthController
{
    public static function auth(Router $router)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $respuesta = self::postAuth();
        } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $respuesta = self::getAuth();
        }

        $router->render('Response', [
            'respuesta' => $respuesta
        ]);
    }

    private static function getAuth()
    {
        return [
            "status" => "ok",
            "mensaje" => "Entró en GET"
        ];
    }

    private static function postAuth()
    {
        $usuario = new Usuario;
        $usuario->sincronizar($_POST);
        $usuarioExiste = $usuario->where('nombre', $usuario->nombre);
        if (!is_null($usuarioExiste)) {
            return [
                    "status" => 200,
                    "data" => [],
                    "mensaje" => "El usuario ya existe"
                ];
        } else {
            $error = $usuario->validador();
            $usuario->hashPassword();
            if (count($error) === 0) {
                $resultado =  $usuario->guardar();
                if ($resultado) {
                    $resultado = self::registrarPerfil(json_decode($_POST['perfil']));
                    return [
                        "status" => true,
                        "data" => $_POST,
                        "mensaje" => "Usuario Registrado correctamente"
                    ];
                }
            } else {
                return [
                    "status" => false,
                    "data" => $error,
                    "mensaje" => "Error a insertar el usuario"
                ];
            }
        }
    }

    private static function registrarPerfil($args) {
        $perfil = new Perfil;
        $perfil->sincronizar($args);
        $perfil->guardar();
    }
}
