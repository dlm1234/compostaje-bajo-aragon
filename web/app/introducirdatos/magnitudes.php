<?php
// Incluir archivos de conexión y verificación de sesión
include("../conexion.php");
include("../verificar_sesion.php");
include("../permiso_rol_lectura.php");

// Obtener el nombre de usuario de la sesión
if (isset($_SESSION['nombre_usuario'])) {
    $nombre_usuario = $_SESSION['nombre_usuario'];
} else {
    // Considera redireccionar al usuario a la página de inicio de sesión o manejar el error como prefieras
    die("Error: El usuario no está logueado.");
}

// Obtener los módulos
$modulos = [];
$result = $conexion->query("SELECT id_modulo FROM composicion_modulo");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $modulos[] = $row;
    }
    $result->free();
} else {
    echo "Error en la consulta de módulos: " . $conexion->error;
}

// Obtener los lotes
$lotes = [];
$result = $conexion->query("SELECT id_lote FROM lote");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $lotes[] = $row;
    }
    $result->free();
} else {
    echo "Error en la consulta de lotes: " . $conexion->error;
}

// Verificar si se han enviado los datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los valores de las variables del formulario
    $fecha = $_POST['fecha'];
    $localidad = $_POST['codigo_localidad'];
    $codigo_area = $_POST['codigo_area'];
    $fila = $_POST['fila'];
    $modulo = $_POST['Modulo'];

    // Consulta para obtener el id_modulo
    $sql = "SELECT id_modulo FROM composicion_modulo WHERE codigo_localidad = '$localidad' AND codigo_area = '$codigo_area' AND nombre_fila = '$fila' AND nombre_modulo = '$modulo'";
    $result = $conexion->query($sql);
    // Verificar si se encontró algún resultado
    if ($result && $result->num_rows > 0) {
        // Si se encontró un resultado, asigna el id_modulo a una variable
        $row = $result->fetch_assoc();
        $id_modulo = $row['id_modulo'];

        // Consulta para obtener el id_lote asociado al id_modulo
        $sql_lote = "SELECT id_lote FROM composicion_modulo WHERE id_modulo = '$id_modulo'";
        $result_lote = $conexion->query($sql_lote);

        if ($result_lote && $result_lote->num_rows > 0) {
            // Si se encontró un resultado, asigna el id_lote a una variable
            $row_lote = $result_lote->fetch_assoc();
            $id_lote = $row_lote['id_lote'];
        } else {
            // Maneja la situación en la que no se encontró ningún id_lote asociado
            $id_lote = null;
        }
    } else {
        // Si no se encontró ningún resultado para el id_modulo, asigna null a $id_modulo y $id_lote
        die("Error: ID_MODULO o ID_LOTE no validos.");
    }
}

    //Modulo, fecha, lote y usuario ya
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../estilos.css">
    <title>Magnitudes</title>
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
    <form action="guardar_magnitudes.php" method="POST">
        <div class="section-title"><h3>Magnitudes</h3></div>

        <input type="hidden" id="fecha" name="fecha" value="<?php echo date('Y-m-d'); ?>">

        <label for="temperaturaIzquierda">Temperatura Izquierda</label>
        <input type="number" id="temperaturaIzquierda" name="temperatura_izquierda" required min="-50" max="100">

        <label for="temperaturaCentro">Temperatura Centro</label>
        <input type="number" id="temperaturaCentro" name="temperatura_centro" required min="-50" max="100">

        <label for="temperaturaDerecha">Temperatura Derecha</label>
        <input type="number" id="temperaturaDerecha" name="temperatura_derecha" required min="-50" max="100">

        <label for="temperaturaAmbiente">Temperatura Ambiente</label>
        <input type="number" id="temperaturaAmbiente" name="temperatura_ambiente" required min="-50" max="100">

        <label for="humedad">Humedad</label>
        <input type="text" id="humedad" name="humedad" required>

        <label for="llenado">Llenado</label>
        <select id="llenado" name="llenado" required>
            <?php
            // Iterar de 10 en 10 hasta 100 para generar las opciones
            for ($i = 0; $i <= 100; $i += 10) {
                echo "<option value=\"$i\">$i%</option>";
            }
            ?>
        </select>

        <!-- Mostrar opciones para seleccionar el módulo y el lote -->
        <input type="hidden" name="id_lote" value="<?php echo ($id_lote); ?>">
        <input type="hidden" name="id_modulo" value="<?php echo htmlspecialchars($id_modulo); ?>">
        <input type="hidden" name="nombre_usuario" value="<?php echo htmlspecialchars($nombre_usuario); ?>">

        <label for="observaciones">Observaciones</label>
        <textarea id="observaciones" name="observaciones" rows="5" cols="127"></textarea>

        <!-- Agregar checkbox para la opción de Automático/Manual -->
        <div>
            <button class="submit-button" type="submit"><h3>Siguiente</h3></button>
        </div>
    </form>
</body>
</html>