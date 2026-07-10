<?php
include("../../conexion.php");
include("../../verificar_sesion.php");


// Verificar si se ha enviado el método POST
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    // Obtener el ID del lote desde la URL
    $idLote = $_GET['id'];

    // Obtener los datos del lote a editar
    $sql = "SELECT * FROM lote WHERE id_lote = '$idLote'";
    $result = $conexion->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $fechaInicio = $row["fecha_apertura"];
        $fechaFin = $row["fecha_cierre"];
    } else {
        echo "Lote no encontrado.";
        exit;
    }
} else {
    echo "Parámetros incorrectos.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Lote</title>
    <link rel="stylesheet" href="../../estilos.css">
</head>
<body class="administracion-lote">
<header class="encabezado">
        <img src="../../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
        <img src="../../imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
</header>
<div class="botones">
<a href="../../opciones.php" onclick="history.go()" class="botonatras"> <img src="../../imagenes/casita.png" alt="volver al inicio" width="20" height="20"></a>
    <a href="../../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
</div>
<h2>Editar Lote</h2>
<form method="post" action="guardar_lote.php">
    <input type="hidden" name="id_lote_original" value="<?php echo $idLote; ?>">
    <label for="id_lote">ID de Lote:</label><br>
    <input type="text" id="id_lote" name="id_lote" value="<?php echo $idLote; ?>" readonly><br>
    <label for="fecha_inicio">Fecha de Inicio:</label><br>
    <input type="date" id="fecha_inicio" name="fecha_inicio" value="<?php echo $fechaInicio; ?>"><br>
    <label for="fecha_fin">Fecha de Fin:</label><br>
    <input type="date" id="fecha_fin" name="fecha_fin" value="<?php echo $fechaFin; ?>"><br>
    <input type="submit" value="Aceptar">
</form>
</body>
</html>
