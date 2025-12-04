<?php

namespace Model;

class UsuarioPerfil extends ActiveRecord
{
    protected static $tabla = 'usuario_perfil';
    protected static $columnasDB = ['dni', 'nombre_usuario'];

    public function __construct($args = [])
    {
        $this->dni = $args['dni'];
        $this->nombre_usuario = $args['nombre_usuario'];
    }
}
