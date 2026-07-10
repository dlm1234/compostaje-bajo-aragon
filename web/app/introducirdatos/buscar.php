<?php
// Incluir el archivo de conexión a la base de datos
include("../conexion.php");
include("../verificar_sesion.php");
include("../permiso_rol_lectura.php");

// Recibir los datos del formulario
$localidad = $_GET['localidad'] ?? '';
$area = $_GET['area'] ?? '';
$fila = $_GET['fila'] ?? '';
$modulo = $_GET['modulo'] ?? '';
$lote = $_GET['lote'] ?? '';
$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin = $_GET['fecha_fin'] ?? '';
$orden = $_GET['orden'] ?? 'asc'; // Valor predeterminado para el orden

// Construir la consulta SQL basada en los filtros seleccionados
$sql = "SELECT e.* FROM estado e
        INNER JOIN lote l ON e.id_lote = l.id_lote
        INNER JOIN localidad loc ON l.nombre_localidad = loc.nombre_localidad
        WHERE 1";

if (!empty($localidad)) {
    $sql .= " AND loc.nombre_localidad = '$localidad'";
}
if (!empty($area)) {
    // Ajusta esta parte según tu estructura de base de datos
}
if (!empty($fila)) {
    // Ajusta esta parte según tu estructura de base de datos
}
if (!empty($modulo)) {
    // Ajusta esta parte según tu estructura de base de datos
}
if (!empty($lote)) {
    // Ajusta esta parte según tu estructura de base de datos
}
if (!empty($fecha_inicio)) {
    $sql .= " AND e.fechahora_estado >= '$fecha_inicio'";
}
if (!empty($fecha_fin)) {
    $sql .= " AND e.fechahora_estado <= '$fecha_fin'";
}

// Agregar ordenamiento
$sql .= " ORDER BY e.fechahora_estado $orden";

// Ejecutar la consulta
$resultado = $conexion->query($sql);

// Verificar si se encontraron resultados
if ($resultado) {
    if ($resultado->num_rows > 0) {
        // Mostrar los resultados en una tabla HTML
        echo "<table border='1'>";
        // Mostrar encabezados de columnas
        echo "<tr>";
        while ($fieldinfo = $resultado->fetch_field()) {
            echo "<th>{$fieldinfo->name}</th>";
        }
        echo "</tr>";
        // Mostrar filas de datos
        while ($fila = $resultado->fetch_assoc()) {
            echo "<tr>";
            foreach ($fila as $valor) {
                echo "<td>$valor</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "No se encontraron resultados.";
    }
} else {
    // Mostrar error si la consulta falla
    echo "Error al ejecutar la consulta: " . $conexion->error;
}

// Cerrar la conexión
$conexion->close();
?>