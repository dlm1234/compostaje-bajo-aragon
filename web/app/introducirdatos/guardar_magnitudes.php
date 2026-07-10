<?php
// Incluir archivo de conexión
include("../conexion.php");

// Obtener los datos del formulario
$fecha = $_POST['fecha'];
$temperaturaIzquierda = $_POST['temperatura_izquierda'];
$temperaturaCentro = $_POST['temperatura_centro'];
$temperaturaDerecha = $_POST['temperatura_derecha'];
$temperaturaAmbiente = $_POST['temperatura_ambiente'];
$humedad = $_POST['humedad'];
$observaciones = $_POST['observaciones'];
$llenado = $_POST['llenado'];
$automatico_manual = isset($_POST['automatico_manual']) ? $_POST['automatico_manual'] : 0;
$nombre_usuario = $_POST['nombre_usuario'];
$id_lote = $_POST['id_lote'];
$id_modulo = $_POST['id_modulo'];


// Si el lote esta vacio crear uno

if(empty($id_lote)){
    $crear_lote = "INSERT INTO lote (fecha_apertura, fecha_cierre) VALUES ('$fecha', NULL)";
    if ($conexion->query($crear_lote)) {
        // Si se crea el lote correctamente, obtener su ID recién creado
        $id_lote = $conexion->insert_id;
        // Continuar con el procesamiento del formulario o realizar otras acciones necesarias

    } else {
        // Manejar el caso en el que no se pueda crear el lote
        echo "Error al crear el lote.";
    }
}

// Actualizar lote en composicion_modulo
$actualizar_lote_composicion = "UPDATE composicion_modulo SET id_lote = $id_lote WHERE id_modulo = $id_modulo";
if($conexion->query($actualizar_lote_composicion) === TRUE){
    echo "Composicion_lote actualizada correctamente";
}
else{
    echo "Kachupi Gay";
}

// Insertar los datos en la tabla
$sql = "INSERT INTO estado (fecha_estado, temperatura_izquierda, temperatura_centro, temperatura_derecha, temperatura_externa, humedad, observaciones, llenado, automatico_manual, nombre_usuario, id_lote, id_modulo) VALUES ('$fecha', '$temperaturaIzquierda', '$temperaturaCentro', '$temperaturaDerecha', '$temperaturaAmbiente', '$humedad', '$observaciones', '$llenado', '$automatico_manual', '$nombre_usuario', $id_lote, $id_modulo)";

if ($conexion->query($sql) === TRUE) {
    // Obtener el id_estado de la última inserción
    $id_estado = mysqli_insert_id($conexion);
    // Redireccionar a incidencias.php y pasar el id_estado e id_lote como parámetros
    header("Location: incidencias.php?id_estado=$id_estado&id_lote=$id_lote");
} else {
    echo "Error al insertar datos: " . $conexion->error;
}

// Cerrar la conexión
$conexion->close();
?>