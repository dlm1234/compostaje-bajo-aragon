<?php
// Parámetros de conexión
include("../conexion.php");
include("../verificar_sesion.php");
include("../permiso_rol_lectura.php");

// Obtener los datos del formulario
$id_estado = $_POST['id_estado'];
$id_lote = $_POST['id_lote'];
$fecha = $_POST['fecha'];

// Para borrar el contenido de la carpeta fotos_servidor rm -rf /home/techmdgc/fotos_servidor/*

// Ruta donde se guardan las fotos al servidor TECHMDGC
$ruta_destino = "/home/techmdgc/fotos_servidor/";

// Procesar el formulario si se envió
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar si se seleccionaron incidencias
    if(isset($_POST['incidencia']) && !empty($_POST['incidencia'])) {
        // Iterar sobre las incidencias seleccionadas
        foreach($_POST['incidencia'] as $nombre_incidencia) {
            // Insertar la incidencia en la tabla incidencia_lote
            $query = "INSERT INTO incidencia_lote (id_lote, nombre_incidencia, id_estado) VALUES ('$id_lote', '$nombre_incidencia', '$id_estado')";
            if(mysqli_query($conexion, $query)) {
            } else {
                echo "Error al insertar incidencias";
            }
        }
    }

    // Verificar si se ha enviado un archivo
    if(isset($_FILES['photo'])) {
        // Obtener el último id_estado de la base de datos
            /* $query_last_id = "SELECT MAX(id_estado) AS last_id FROM incidencia_lote";
            $result_last_id = mysqli_query($conexion, $query_last_id);
            $row_last_id = mysqli_fetch_assoc($result_last_id);
            $last_id = $row_last_id['last_id']; */

        // Nuevo nombre de archivo con el último id_estado y la extensión original
        $nombre_archivo = "" . $id_estado . "." . pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $ruta_temporal = $_FILES['photo']['tmp_name'];
        
        // Mover el archivo al directorio de destino
        if(move_uploaded_file($ruta_temporal, $ruta_destino . $nombre_archivo)) {
            echo "Archivo subido con éxito.";
        } else {
            echo "Error al subir el archivo.";
        }
    } else {
        echo "No se ha seleccionado ningún archivo.";
    }
}
header("Location: acciones.php?id_estado=$id_estado&id_lote=$id_lote");

?>