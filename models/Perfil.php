<?php

namespace Model;

class Perfil extends ActiveRecord
{
    protected static $tabla = 'perfil';
    protected static $columnasDB = ['dni', 'nombre', 'primer_apellido', 'segundo_apellido', 'telefono'];

    public function __construct($args = [])
    {
        $this->dni = $args['dni'];
        $this->nombre = $args['nombre'];
        $this->primer_apellido = $args['primer_apellido'];
        $this->segundo_apellido = $args['segundo_apellido'];
        $this->telefono = $args['telefono'];
    }
}
