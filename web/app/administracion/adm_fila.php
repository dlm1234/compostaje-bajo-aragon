<?php 
// Incluye el archivo "conexion.php", para establecer una conexión con la base de datos.
include("../conexion.php");

// Incluye el archivo "verificar_sesion.php", para verificar si un usuario ha iniciado sesión en la aplicación web.
include("../verificar_sesion.php");
include("../permiso_rol_maestro.php");

// Procesar eliminación de fila
if (isset($_GET['nombre'])) {
    // Recibir el nombre desde la URL
    $nombre = $_GET['nombre'];

    // Consulta SQL para eliminar basándose en el nombre
    $sql = "DELETE FROM fila WHERE nombre_fila = '$nombre'";

    // Ejecutar la consulta
    if ($conexion->query($sql) === TRUE) {
    } else {
        echo "Error al eliminar el registro: " . $conexion->error;
    }
}

// Procesar inserción de fila
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre'])) {
    // Recibir el nombre desde el formulario
    $nombreNuevaFila = $_POST['nombre'];

    // Consulta SQL para insertar la nueva fila
    $sql = "INSERT INTO fila (nombre_fila) VALUES ('$nombreNuevaFila')";

    // Ejecutar la consulta
    if ($conexion->query($sql) === TRUE) {
    } else {
        echo "Error al agregar la nueva fila: " . $conexion->error;
    }
}

// Procesar edición de fila
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['editar_nombre'])) {
    // Recibir el nombre antiguo y el nuevo nombre desde el formulario
    $nombre_antiguo = $_POST['nombre_antiguo'];
    $nuevo_nombre = $_POST['nuevo_nombre'];

    // Consulta SQL para actualizar el nombre de la fila
    $sql = "UPDATE fila SET nombre_fila = '$nuevo_nombre' WHERE nombre_fila = '$nombre_antiguo'";

    // Ejecutar la consulta
    if ($conexion->query($sql) === TRUE) {
    } else {
        echo "Error al actualizar el nombre de la fila: " . $conexion->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tabla de Filas</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../estilos.css">
</head>
<body class="adm_fila">
<header>
    <img src="../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
    <img src="../imagenes/logo-compost.png" alt="logo presume de compost"
    id="logocompost">
</header>
<div class="botones">
<a href="../opciones.php" onclick="history.go()" class="botonatras"> <img src="../imagenes/casita.png" alt="volver al inicio" width="20" height="20"></a>
        <a href="../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
    </div>
  <h2>Filas</h2>
  <table>
    <tr>
      <th>Nombre</th>
      <th>Acciones</th>
    </tr>
    <?php
    $sql = "SELECT * FROM fila";
    // Ejecuta la consulta y guarda el resultado en la variable $result
    $result = $conexion->query($sql);

    if ($result->num_rows > 0) {
    // Mostrar datos de cada fila        echo "Nombre de fila actualizado exitosamente";
      while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>";
        // Mostrar el nombre de la fila en un campo de texto editable
        echo "<form method='post' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "'>";
        echo "<input type='hidden' name='nombre_antiguo' value='{$row["nombre_fila"]}'>";
        echo "<input type='text' name='nuevo_nombre' value='{$row["nombre_fila"]}' required>";
        // Botón para enviar el formulario de edición
        echo "<button type='submit' name='editar_nombre' class='boton-editar'>Editar</button>";
        // Enlace para eliminar la fila
        echo "<a href='?nombre=".urlencode($row["nombre_fila"])."' class='delete-link'>Eliminar</a>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
      }
    } else {
      echo "0 resultados";
    }
    ?>
  </table>
  <h2>Agregar nueva fila</h2>
  <form action="" method="post">
    <label for="nombre">Nombre:</label><br>
    <input type="text" id="nombre" name="nombre"><br>
    <input type="submit" value="Agregar" class="boton-agregar">
  </form>

</body>
</html>

<?php
// Cierra la conexión a la base de datos.
$conexion->close();
?>
