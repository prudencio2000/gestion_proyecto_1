<?php

namespace MVC;

include_once __DIR__ . '/views/Response.php';

class Router
{
    public array $getRoutes = [];
    public array $postRoutes = [];
    public array $putRoutes = [];
    public array $deleteRoutes = [];
    public array $patchRoutes = [];

    // Registrar rutas
    public function get($url, $fn) {
        $this->getRoutes[$url] = $fn;
    }

    public function post($url, $fn) {
        $this->postRoutes[$url] = $fn;
    }

    public function put($url, $fn) {
        $this->putRoutes[$url] = $fn;
    }

    public function delete($url, $fn) {
        $this->deleteRoutes[$url] = $fn;
    }

    public function patch($url, $fn) {
        $this->patchRoutes[$url] = $fn;
    }

    // Comprobar rutas según el método
    public function comprobarRutas() {
        $url_actual = $_SERVER['PATH_INFO'] ?? '/';
        $method = $_SERVER['REQUEST_METHOD'];

        switch ($method) {
            case 'GET':
                $fn = $this->getRoutes[$url_actual] ?? null;
                break;
            case 'POST':
                $fn = $this->postRoutes[$url_actual] ?? null;
                break;
            case 'PUT':
                $fn = $this->putRoutes[$url_actual] ?? null;
                break;
            case 'DELETE':
                $fn = $this->deleteRoutes[$url_actual] ?? null;
                break;
            case 'PATCH':
                $fn = $this->patchRoutes[$url_actual] ?? null;
                break;
            default:
                $fn = null;
        }

        if ($fn) {
            call_user_func($fn, $this);
        } else {
            echo "Página No Encontrada o Ruta no válida";
        }
    }

    // Renderizar vistas
    public function render($view, $datos = []) {
        foreach ($datos as $key => $value) {
            $$key = $value;
        }
        include __DIR__ . "/views/$view.php";
    }
}
