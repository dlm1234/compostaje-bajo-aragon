<?php
include("../verificar_sesion.php");
include("../conexion.php");
include("../permiso_rol_maestro.php");

// Verificar si se ha enviado el formulario para agregar una nueva incidencia
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar_incidencia"])) {
    $nombre_incidencia = $_POST["nombre_incidencia"];

    // Insertar la nueva incidencia en la base de datos
    $sql = "INSERT INTO incidencia (nombre_incidencia) VALUES ('$nombre_incidencia')";
    $resultado = mysqli_query($conexion, $sql);

    if (!$resultado) {
        echo "Error al agregar la incidencia: " . mysqli_error($conexion);
    }
}

// Verificar si se ha enviado el formulario para eliminar una incidencia
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar_incidencia"])) {
    $id_incidencia = $_POST["id_incidencia"];

    // Eliminar la incidencia de la base de datos
    $sql = "DELETE FROM incidencia WHERE nombre_incidencia = '$id_indencia'";
    $resultado = mysqli_query($conexion, $sql);

    if (!$resultado) {
        echo "Error al eliminar la incidencia: " . mysqli_error($conexion);
    }
}

// Verificar si se ha enviado el formulario para editar una incidencia
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar_incidencia"])) {
    $id_incidencia = $_POST["id_incidencia"];
    $nuevo_nombre = $_POST["nuevo_nombre_incidencia"];

    // Actualizar la incidencia en la base de datos
    $sql = "UPDATE incidencia SET nombre_incidencia = '$nuevo_nombre' WHERE nombre_incidencia = '$id_indencia'";
    $resultado = mysqli_query($conexion, $sql);

    if (!$resultado) {
        echo "Error al editar la incidencia: " . mysqli_error($conexion);
    }
}

// Obtener todas las incidencias de la base de datos
$sql = "SELECT * FROM incidencia";
$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    echo "Error al obtener las incidencias: " . mysqli_error($conexion);
}

?>

<!DOCTYPE html>
<html>
<head>
  <title>Tabla de Incidencias</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../estilos.css">
</head>
<body class="adm_incidencia" id="administracion_general">

<header>
        <img src="../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
        <img src="../imagenes/logo-compost.png" alt="logo presume de compost"
            id="logocompost">
    </header>
    <div class="botones">
    <a href="../opciones.php" onclick="history.go()" class="botonatras"> <img src="../imagenes/casita.png" alt="volver al inicio" width="20" height="20"></a>
      <a href="../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
    </div>
    <main>
        <h1>Administración de Incidencias</h1>

        <!-- Formulario para agregar una nueva incidencia -->
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="nombre_incidencia">Nueva Incidencia:</label>
            <input type="text" id="nombre_incidencia" name="nombre_incidencia" required>
            <button type="submit" name="agregar_incidencia">Agregar</button>
        </form>

        <!-- Lista de incidencias existentes -->
        <h2>Incidencias existentes:</h2>
        <ul>
            <?php
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<li>
                        <form method='post' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "' style='display:inline;'>
                            <input type='hidden' name='id_incidencia' value='{$fila['nombre_incidencia']}'>
                            <input type='text' name='nuevo_nombre_incidencia' value='{$fila['nombre_incidencia']}' required>
                            <button type='submit' name='editar_incidencia'>Editar</button>
                        </form>
                        <form method='post' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "' style='display:inline;'>
                            <input type='hidden' name='id_incidencia' value='{$fila['nombre_incidencia']}'>
                            <button type='submit' name='eliminar_incidencia'>Eliminar</button>
                        </form>
                    </li>";
            }
            ?>
        </ul>
    </main>
</body>

</html>
