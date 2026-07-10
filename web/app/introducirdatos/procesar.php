<?php
include("../permiso_rol_lectura.php");
// procesar.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Accede a las variables POST para obtener el estado de los checkboxes
    $removidoSuperficial = isset($_POST['removido_superficial']) ? 1 : 0;
    $removidoProfundo = isset($_POST['removido_profundo']) ? 1 : 0;
    $regar = isset($_POST['regar']) ? 1 : 0;
    $finModulo = isset($_POST['fin_modulo']) ? 1 : 0;
    $finLote = isset($_POST['fin_lote']) ? 1 : 0;

    // Aquí puedes conectar a tu base de datos y almacenar los valores
    // Puedes usar MySQLi, PDO u otro método según tu preferencia
    // Ejemplo con MySQLi:
    include("../conexion.php");

    // Ejemplo de consulta para insertar los datos en la base de datos
    $query = "INSERT INTO nombre_tabla (removido_superficial, removido_profundo, regar, fin_modulo, fin_lote) VALUES ($removidoSuperficial, $removidoProfundo, $regar, $finModulo, $finLote)";

    if ($conn->query($query) === TRUE) {
        echo "Datos insertados correctamente en la base de datos.";
    } else {
        echo "Error al insertar datos: " . $conn->error;
    }

}
?>