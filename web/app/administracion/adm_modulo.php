<?php
// Incluir el archivo de conexión a la base de datos
include("../conexion.php");
include("../verificar_sesion.php");
include("../permiso_rol_maestro.php");

// Inicializar la variable de mensaje
$mensaje = "";

// Procesar eliminación de módulo
if (isset($_GET['eliminar_modulo'])) {
    // Recibir el nombre de módulo desde la URL
    $nombre_modulo = $_GET['eliminar_modulo'];

    // Consulta SQL para eliminar módulo basándose en el nombre de módulo
    $sql_eliminar_modulo = "DELETE FROM modulo WHERE nombre_modulo = '$nombre_modulo'";

    // Ejecutar la consulta
    if ($conexion->query($sql_eliminar_modulo) === TRUE) {
        // Redireccionar para evitar reenvío de formulario al recargar la página                        
        header("Location: adm_modulo.php");
        exit();
    } else {
        echo "Error al eliminar el módulo: " . $conexion->error;
    }
}

// Procesar edición de módulo
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre_modulo'], $_POST['nuevo_nombre_modulo'])) {
    // Recibir el nombre de módulo desde el formulario
    $nombre_modulo = $_POST['nombre_modulo'];
    $nuevo_nombre_modulo = $_POST['nuevo_nombre_modulo'];

    // Consulta SQL para actualizar el nombre del módulo
    $sql_editar_modulo = "UPDATE modulo SET nombre_modulo = '$nuevo_nombre_modulo' WHERE nombre_modulo = '$nombre_modulo'";

    // Ejecutar la consulta
    if ($conexion->query($sql_editar_modulo) === TRUE) {
        // Redireccionar para evitar reenvío de formulario al recargar la página
        header("Location: adm_modulo.php");
        exit();
    } else {
        echo "Error al editar el módulo: " . $conexion->error;
    }
}

// Procesar inserción de nuevo módulo
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre_modulo'])) {
    // Recibir el nombre de módulo desde el formulario
    $nombre_modulo = $_POST['nombre_modulo'];

    // Consulta SQL para verificar si el número de módulo ya existe
    $sql_verificar_numero = "SELECT nombre_modulo FROM modulo WHERE nombre_modulo = '$nombre_modulo'";
    $resultado = $conexion->query($sql_verificar_numero);

    if ($resultado->num_rows > 0) {
        // El número ya existe, mostrar mensaje de error
        $mensaje = "Ya está en uso, por favor, intente con otro.";
    } else {
        // Consulta SQL para insertar el nuevo módulo
        $sql_nuevo_modulo = "INSERT INTO modulo (nombre_modulo) VALUES ('$nombre_modulo')";

        // Ejecutar la consulta
        if ($conexion->query($sql_nuevo_modulo) === TRUE) {
            // Redireccionar para evitar reenvío de formulario al recargar la página
            header("Location: adm_modulo.php");
            exit();
        } else {
            echo "Error al agregar el nuevo módulo: " . $conexion->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tabla de Módulos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../estilos.css">
</head>
<body class="adm-modulo">
<header>
        <img src="../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
        <img src="../imagenes/logo_presume_de_compost_Mesa-de-trabajo-4(1).png" alt="logo presume de compost"
            id="logocompost">
</header>
    <div class="botones">
    <a href="../opciones.php" onclick="history.go()" class="botonatras"> <img src="../imagenes/casita.png" alt="ir a la pagina anterior" width="20" height="20"></a>
      <a href="cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
    </div>
    <main>
        <h1>Administración de Módulos</h1>
        <!-- Formulario para agregar un nuevo módulo -->
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="nombre_modulo">Nombre del Módulo:</label>
            <input type="text" id="nombre_modulo" name="nombre_modulo">
            <button type="submit" name="agregar_modulo" class="edit-button">Agregar</button>
        </form>

        <!-- Tabla de módulos existentes -->
        <h2>Módulos existentes:</h2>
        <table>
            <tr>
                <th>Nombre del Módulo</th>
                <th>Acciones</th>
            </tr>
            <?php
            // Consulta SQL para seleccionar todos los módulos de la base de datos
            $sql = "SELECT * FROM modulo";
            $result = $conexion->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>";
                    // Mostrar el nombre del módulo en un campo de texto editable
                    echo "<form method='post' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "'>";
                    echo "<input type='hidden' name='nombre_modulo' value='{$row["nombre_modulo"]}'>";
                    echo "<input type='text' name='nuevo_nombre_modulo' value='{$row["nombre_modulo"]}' class='edit-input' required>";
                    echo "</td>";
                    // Botón para enviar el formulario de edición
                    echo "<td>";
                    echo "<button type='submit' name='editar_modulo' class='edit-button'>Editar</button>";
                    // Enlace para eliminar el módulo
                    echo "<a href='?eliminar_modulo=" . urlencode($row["nombre_modulo"]) . "' class='delete-link'>Eliminar</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='2'>No hay módulos disponibles</td></tr>";
            }
            ?>
        </table>
    </main>
</body>
</html>

<?php
// Cierra la conexión a la base de datos.
$conexion->close();
?>
