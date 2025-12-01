<?php

$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "prestaito";

$conexion = mysqli_connect($servidor, $usuario, $contrasena, $base_datos);
if (!$conexion) {
    echo "Error al conectar a la base de datos";
}

