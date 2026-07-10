<?php
// Inicio del script PHP y conexión a la base de datos

include("../conexion.php");
include("../verificar_sesion.php");
include("../permiso_rol_lectura.php");

// Guardar la fecha en una variable
$fecha = $_SESSION['fecha'] ?? '';

// Encargado de mostrar el desplegable de filas y modulos

$filas = [];
if ($conexion) {
    // Modificar la consulta para incluir la cláusula WHERE
    $result_filas = $conexion->query("SELECT DISTINCT nombre_fila FROM composicion_modulo WHERE codigo_area = '{$_SESSION['codigoLote']}'");
    if ($result_filas) {
        while ($row_fila = $result_filas->fetch_assoc()) {
            $filas[] = $row_fila;
        }
        $result_filas->free();
    } else {
        echo "Error en la consulta de filas: " . $conexion->error;
    }
}

// Obtener los nombres de los módulos
$nombres_modulo = [];
if ($conexion) {
    // Modificar la consulta para incluir la cláusula WHERE
    $result_modulos = $conexion->query("SELECT DISTINCT nombre_modulo FROM composicion_modulo WHERE codigo_area = '{$_SESSION['codigoLote']}'");
    if ($result_modulos) {
        while ($row_modulo = $result_modulos->fetch_assoc()) {
            $nombres_modulo[] = $row_modulo;
        }
        $result_modulos->free();
    } else {
        echo "Error en la consulta de nombres de módulos: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../estilos.css">
</head>
<body class="introducir">
    <header>
        <img src="../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
        <img src="../imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
    </header>
    <div class="botones">
    <a href="../opciones.php" onclick="history.go()" class="botonatras"> <img src="../imagenes/casita.png" alt="volver al inicio" width="20" height="20"></a>
        <a href="../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
    </div>
    <form action="magnitudes.php" method="post">
        <!-- Resto del formulario -->
        <div class="section-title"><h3>Datos</h3></div>

        <!-- Los campos siguientes se rellenan automáticamente con valores de la sesión, no necesitas cambiarlos -->
        <div class="form-group">
            <label for="fecha">Fecha:</label>
            <input type="text" name="fecha" value="<?php echo $fecha; ?>" readonly>
        </div>
        <div class="form-group">
            <input type="hidden" name="codigo_localidad" value="<?php echo $_SESSION['codigo_localidad']; ?>">
        </div>
        <div class="form-group">
            <label for="localidad">Localidad:</label>
            <input type="text" name="localidad" value="<?php echo $_SESSION['localidad'] ?? ''; ?>" readonly>
        </div>
        <div class="form-group">
            <label for="codigoArea">Código area:</label>
            <input type="text" name="codigo_area" value="<?php echo $_SESSION['codigoLote'] ?? ''; ?>" readonly>
        </div>
        <div class="form-group">
            <label for="fila">Fila:</label>
            <select id="fila" name="fila" required>
                <?php foreach ($filas as $fila) { ?>
                    <option value="<?php echo htmlspecialchars($fila['nombre_fila']); ?>">
                        <?php echo htmlspecialchars($fila['nombre_fila']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label for="nombre_modulo">Nombre Modulo:</label>
            <select id="nombre_modulo" name="Modulo" required>
                <?php foreach ($nombres_modulo as $nombre_modulo) { ?>
                    <option value="<?php echo htmlspecialchars($nombre_modulo['nombre_modulo']); ?>">
                        <?php echo htmlspecialchars($nombre_modulo['nombre_modulo']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <button class="submit-button" type="submit"><h3>Siguiente</h3></button>
    </form>
</body>
</html>