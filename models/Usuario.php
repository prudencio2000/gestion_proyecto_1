<?php

namespace Model;

class Usuario extends ActiveRecord
{
    protected static $tabla = 'usuario';
    protected static $columnasDB = ['nombre', 'email', 'contrasena', 'tipo'];

    public function __construct($args = [])
    {
        $this->nombre = $args['nombre'];
        $this->email = $args['email'];
        $this->contrasena = $args['contrasena'];
        $this->tipo = $args['tipo'];
    }

    public function hashPassword(): void
    {
        $this->contrasena = password_hash($this->contrasena, PASSWORD_BCRYPT);
    }

    public function validador()
    {
        $error = [];
        if (strlen($this->nombre) > 20) {
            $error['nombre'] = 'El nombre del usuario supera la longitud; debe tener 20 caracteres como máximo.';
        }
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $error['email'] = 'El formato del correo electrónico es incorrecto. Debe tener un "@" y un ".com".';
        }
        
        if ($this->tipo !== 'unico' && $this->tipo !== 'familia' && $this->tipo !== 'empresa') {
            $error['tipo'] = 'El tipo debe ser "unico", "familia" o "empresa".';
        }

        return $error;
    }
}
