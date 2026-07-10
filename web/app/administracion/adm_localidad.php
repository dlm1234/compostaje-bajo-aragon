<?php
// Incluye el archivo "conexion.php", para establecer una conexión con la base de datos.
include("../conexion.php");

// Incluye el archivo "verificar_sesion.php", para verificar si un usuario ha iniciado sesión en la aplicación web.
include("../verificar_sesion.php");
include("../permiso_rol_maestro.php");

// Procesar eliminación
if (isset($_GET['codigo'])) {
    // Recibir el código desde la URL
    $codigo = $_GET['codigo'];

    // Consulta SQL para eliminar basándose en el código
    $sql = "DELETE FROM localidad WHERE codigo_localidad = '$codigo'";

    // Ejecutar la consulta
    if ($conexion->query($sql) === TRUE) {
        // La eliminación se realizó correctamente
    } else {
        echo "Error al eliminar el registro: " . $conexion->error;
    }
}

// Procesar inserción
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar_localidad"])) {
    // Recibir el código y nombre desde el formulario
    $codigoNuevaLocalidad = $_POST['codigo'];
    $nombreNuevaLocalidad = $_POST['nombre'];

    // Consulta SQL para insertar la nueva localidad
    $sql = "INSERT INTO localidad (codigo_localidad, nombre_localidad) VALUES ('$codigoNuevaLocalidad', '$nombreNuevaLocalidad')";

    // Ejecutar la consulta
    if ($conexion->query($sql) === TRUE) {
        // La inserción se realizó correctamente
    } else {
        echo "Error al agregar la nueva localidad: " . $conexion->error;
    }
}

// Procesar edición
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar_localidad"])) {
    // Recibir el código, el nuevo nombre y los nuevos habitantes desde el formulario
    $codigo_localidad = $_POST["codigo_localidad"];
    $nuevo_nombre = $_POST["nuevo_nombre_localidad"];
    $nuevos_habitantes = $_POST["nuevos_habitantes_localidad"];

    // Actualizar el nombre y los habitantes de la localidad en la base de datos
    $sql = "UPDATE localidad SET nombre_localidad = '$nuevo_nombre', habitantes = '$nuevos_habitantes' WHERE codigo_localidad = '$codigo_localidad'";
    $resultado = $conexion->query($sql);

    if (!$resultado) {
        echo "Error al editar la localidad: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tabla de Localidades</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../estilos.css">
</head>
<body class="adm_localidad">
<header>
        <img src="../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
        <img src="../imagenes/logo-compost.png" alt="logo presume de compost"
            id="logocompost">
</header>
    <div class="botones">
    <a href="../opciones.php" onclick="history.go()" class="botonatras"> <img src="../imagenes/casita.png" alt="ir a la pagina anterior" width="20" height="20"></a>
      <a href="cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
    </div>
    <main>
        <h1>Administración de Localidades</h1>

        <!-- Formulario para agregar una nueva localidad -->
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="codigo">Código:</label>
            <input type="text" id="codigo" name="codigo">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre">
            <button type="submit" name="agregar_localidad">Agregar</button>
        </form>

        <!-- Tabla de localidades existentes -->
        <h2>Localidades existentes:</h2>
        <table>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Habitantes</th>
                <th>Acciones</th>
            </tr>
            <?php
            // Consulta SQL para seleccionar todas las localidades de la base de datos
            $sql = "SELECT * FROM localidad";
            $result = $conexion->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["codigo_localidad"] . "</td>";
                    echo "<td>";
                    // Mostrar el nombre de la localidad en un campo de texto editable
                    echo "<form method='post' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "'>";
                    echo "<input type='hidden' name='codigo_localidad' value='{$row["codigo_localidad"]}'>";
                    echo "<input type='text' name='nuevo_nombre_localidad' value='{$row["nombre_localidad"]}' class='edit-input' required>";
                    echo "</td>";
                    // Campo de entrada para los habitantes
                    echo "<td>";
                    echo "<input type='text' name='nuevos_habitantes_localidad' value='{$row["habitantes"]}' class='edit-input' required>";
                    echo "</td>";
                    // Botón para enviar el formulario de edición
                    echo "<td><button type='submit' name='editar_localidad' class='edit-button'>Editar</button></form>";
                    // Enlace para eliminar la localidad
                    echo "<td><a href='?codigo=" . urlencode($row["codigo_localidad"]) . "' class='delete-link'>Eliminar</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No hay localidades disponibles</td></tr>";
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
