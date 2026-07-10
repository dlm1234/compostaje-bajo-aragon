<?php
// Iniciar la sesión para poder acceder a las variables de sesión
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['nombre_usuario'])) {
// Redirigir a la página de inicio de sesión si no ha iniciado sesión
    header("Location: index.php");
// Finalizar la ejecución del script para evitar que se procese más código después de la redirección
    exit();
    }   
?>