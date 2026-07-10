<?php
include("../verificar_sesion.php");
include("../conexion.php");
include("../permiso_rol_maestro.php");

// Verificar si se ha enviado el formulario para agregar una nueva acción
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar_accion"])) {
    $nombre_accion = $_POST["nombre_accion"];

    // Insertar la nueva acción en la base de datos
    $sql = "INSERT INTO accion (nombre_accion) VALUES ('$nombre_accion')";
    $resultado = mysqli_query($conexion, $sql);

    if (!$resultado) {
        echo "Error al agregar la acción: " . mysqli_error($conexion);
    }
}

// Verificar si se ha enviado el formulario para eliminar una acción
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar_accion"])) {
    $id_accion = $_POST["id_accion"];

    // Eliminar la acción de la base de datos
    $sql = "DELETE FROM accion WHERE nombre_accion = '$id_accion'";
    $resultado = mysqli_query($conexion, $sql);

    if (!$resultado) {
        echo "Error al eliminar la acción: " . mysqli_error($conexion);
    }
}

// Verificar si se ha enviado el formulario para editar una acción
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar_accion"])) {
    $id_accion = $_POST["id_accion"];
    $nuevo_nombre = $_POST["nuevo_nombre_accion"];

    // Actualizar la acción en la base de datos
    $sql = "UPDATE accion SET nombre_accion = '$nuevo_nombre' WHERE nombre_accion = '$id_accion'";
    $resultado = mysqli_query($conexion, $sql);

    if (!$resultado) {
        echo "Error al editar la acción: " . mysqli_error($conexion);
    }
}

// Obtener todas las acciones de la base de datos
$sql = "SELECT * FROM accion";
$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    echo "Error al obtener las acciones: " . mysqli_error($conexion);
}

?>
<!DOCTYPE html>
<html>
<head>
  <title>Tabla de Acciones</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../estilos.css">
</head>
<body class="adm_accion">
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
        <h1>Administración de Acciones</h1>

        <!-- Formulario para agregar una nueva acción -->
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="nombre_accion">Nueva Acción:</label>
            <input type="text" id="nombre_accion" name="nombre_accion" required>
            <button type="submit" name="agregar_accion">Agregar</button>
        </form>

        <!-- Lista de acciones existentes -->
        <h2>Acciones existentes:</h2>
        <ul>
            <?php
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<li>
                        <form method='post' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "' style='display:inline;'>
                            <input type='hidden' name='id_accion' value='{$fila['nombre_accion']}'>
                            <input type='text' name='nuevo_nombre_accion' value='{$fila['nombre_accion']}' required>
                            <button type='submit' name='editar_accion'>Editar</button>
                        </form>
                        <form method='post' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "' style='display:inline;'>
                            <input type='hidden' name='id_accion' value='{$fila['nombre_accion']}'>
                            <button type='submit' name='eliminar_accion'>Eliminar</button>
                        </form>
                    </li>";
            }
            ?>
        </ul>
    </main>
</body>

</html>