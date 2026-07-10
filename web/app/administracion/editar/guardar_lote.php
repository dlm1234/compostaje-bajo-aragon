<?php
include("../../conexion.php");
include("../../verificar_sesion.php");

// Verificar si se ha enviado el método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario
    $idLoteOriginal = $_POST['id_lote_original'];
    $fechaInicio = $_POST['fecha_inicio'];
    $fechaFin = $_POST['fecha_fin'];

    // Consultar la base de datos para actualizar los datos del lote
    $sql = "UPDATE lote SET fecha_apertura=?, fecha_cierre=? WHERE id_lote=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssi", $fechaInicio, $fechaFin, $idLoteOriginal);

    // Ejecutar la consulta y verificar si se realizó correctamente
    if ($stmt->execute()) {
        // Redirigir de nuevo a la página de administración de lotes con un mensaje de éxito
        header("Location: ../adm_lote.php?mensaje=¡Lote actualizado correctamente!");
        exit();
    } else {
        // Mostrar un mensaje de error si la consulta falla
        echo "Error al actualizar el lote: " . $conexion->error;
    }

    // Cerrar la declaración y la conexión
    $stmt->close();
    $conexion->close();
} else {
    // Si no se recibió un formulario POST, redirigir a la página de inicio
    header("Location: index.php");
    exit();
}
?>
