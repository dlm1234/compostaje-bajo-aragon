<?php
// Verificar si el usuario tiene permiso para acceder a esta funcionalidad
if ($_SESSION['rol_tipo_rol'] !== 'admin' && $_SESSION['rol_tipo_rol'] !== 'maestro compostero') {
    // Si el usuario no tiene permiso, redirigir a una página de error o a otra página adecuada
    header("Location: ../opciones.php");
    exit; // Terminar la ejecución del script
}
?>
