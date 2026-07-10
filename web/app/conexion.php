<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = getenv("DB_HOST") ?: "localhost";
$username = getenv("DB_USER") ?: "compost_user";
$password = getenv("DB_PASSWORD") ?: "change_me";
$database = "composteras";

$conexion = new mysqli($servername, $username, $password, $database);

if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}
?>