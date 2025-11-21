<?php 
error_reporting(0);

header("Content-Type: application/json");
echo is_null($respuesta) ? "" : json_encode($respuesta );