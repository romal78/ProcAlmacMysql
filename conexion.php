<?php
// Definición de variables para la conexión a la base de datos MySQL
$servidor = "localhost";
$baseDatos = "procalmmysql";
$usuario = "root";
$contraseña = "";
$puerto = 3306;

// Crear conexión a MySQL
$conexion = new mysqli($servidor, $usuario, $contraseña, $baseDatos, $puerto);

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Establecer el charset a UTF-8
$conexion->set_charset("utf8mb4");

// Opcional: Mostrar mensaje de conexión exitosa
// echo "Conexión a la base de datos MySQL realizada correctamente <br>";
?>