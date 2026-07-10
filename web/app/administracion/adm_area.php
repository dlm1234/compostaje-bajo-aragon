<?php
// Incluye el archivo "conexion.php", para establecer una conexión con la base de datos.
include("../conexion.php");

// Incluye el archivo "verificar_sesion.php", para verificar si un usuario ha iniciado sesión en la aplicación web.
include("../verificar_sesion.php");
include("../permiso_rol_maestro.php");

// Procesar eliminación de área
if (isset($_GET['codigo'])) {
    // Recibir el código del área desde la URL
    $codigo = $_GET['codigo'];

    // Consulta SQL para eliminar basándose en el código del área
    $sql = "DELETE FROM area WHERE codigo_area = '$codigo'";

    // Ejecutar la consulta
    if ($conexion->query($sql) === TRUE) {
    } else {
        echo "Error al eliminar el área: " . $conexion->error;
    }
}

// Procesar inserción de área
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Inicializa variables para los datos del formulario
  $codigoArea = $nombreArea = $localidadArea = "";

  // Comprueba si las claves 'codigo_area', 'nombre' y 'localidad' existen en $_POST
  if (isset($_POST['codigo_area'])) {
      $codigoArea = $_POST['codigo_area'];
  }

  if (isset($_POST['nombre'])) {
      $nombreArea = $_POST['nombre'];
  }

  if (isset($_POST['localidad'])) {
      $localidadArea = $_POST['localidad'];
  }

  if (isset($_POST['latitud'])) {
    $LatitudArea = $_POST['latitud'];
}

if (isset($_POST['longitud'])) {
  $LongitudArea = $_POST['longitud'];
}

  // Ahora verifica si el código del área ya existe en la base de datos
  $verificarSql = "SELECT * FROM area WHERE codigo_area = '$codigoArea'";
  $verificarResult = $conexion->query($verificarSql);

  if ($verificarResult->num_rows == 0) {
      // El código del área no existe, procede con la inserción
      $insertarSql = "INSERT INTO area (codigo_area, nombre_area, codigo_localidad) VALUES (?, ?, ?)";

      // Prepara la sentencia SQL para evitar inyecciones SQL
      if ($stmt = $conexion->prepare($insertarSql)) {
          // Vincula los parámetros a la sentencia preparada como strings
          $stmt->bind_param("sss", $codigoArea, $nombreArea, $localidadArea);
          // Ejecuta la sentencia preparada
          if ($stmt->execute()) {
              echo "Área agregada correctamente.";
          } else {
              echo "Error al agregar el área: " . $stmt->error;
          }
          // Cierra la sentencia preparada
          $stmt->close();
      } else {
          echo "Error al preparar la consulta: " . $conexion->error;
      }
  } else {
      echo "El código del área ya existe.";
  }
}

// Procesar edición
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar_area"])) {
  $codigo_area = $_POST["codigo_area"];
  $nuevo_nombre = $_POST["nuevo_nombre_area"];

  // Preparar la consulta SQL para evitar inyecciones SQL
  $stmt = $conexion->prepare("UPDATE area SET nombre_area = ? WHERE codigo_area = ?");
  $stmt->bind_param("ss", $nuevo_nombre, $codigo_area);
  
  if ($stmt->execute()) {
      echo "Área actualizada correctamente.";
  } else {
      echo "Error al editar el área: " . $stmt->error;
  }
  $stmt->close();
}

?>

<!DOCTYPE html>
<html>
<head>
  <title>Tabla de Áreas</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../estilos.css">
  <script>
    function confirmarEditar(codigo) {
      if (confirm("¿Estás seguro de que deseas modificar este área?")) {
        // Si el usuario hace clic en "Sí", envía el formulario de edición
        document.getElementById('editar_form_' + codigo).submit();
      } else {
        // Si el usuario hace clic en "No", no realiza ninguna acción
      }
    }
  </script>
</head>
<body class="adm_area">
<header class="encabezado">
        <img src="../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
        <img src="../imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
</header>
    <div class="botones">
    <a href="../opciones.php" onclick="history.go()" class="botonatras"> <img src="../imagenes/casita.png" alt="volver al inicio" width="20" height="20"></a>
        <a href="../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
    </div>
<body>
<h2>Agregar nueva área</h2>
  <form action="" method="post">
    <label for="codigo_area">Código Área:</label><br>
    <input type="text" id="codigo_area" name="codigo_area"><br>

    <label for="nombre">Nombre Área:</label><br>
    <input type="text" id="nombre" name="nombre"><br>

    <label for="latitud">Latitud:</label><br>
    <input type="text" id="latitud" name="latitud"><br>

    <label for="longitud">Longitud:</label><br>
    <input type="text" id="longitud" name="logitud"><br>

    <label for="localidad">Localidad Área:</label><br>
    <select id="localidad" name="localidad">
    
    <?php
    // Consulta SQL para obtener todas las localidades de la tabla "localidad"
    $sqlLocalidades = "SELECT * FROM localidad";

    // Ejecuta la consulta y guarda el resultado en la variable $resultLocalidades
    $resultLocalidades = $conexion->query($sqlLocalidades);

    // Verifica si hay localidades en el resultado de la consulta
    if ($resultLocalidades->num_rows > 0) {
        // Repite sobre cada localidad del resultado y crea una opción para el menú desplegable
        while ($rowLocalidad = $resultLocalidades->fetch_assoc()) {
            echo "<option value='" . $rowLocalidad["codigo_localidad"] . "'>" . $rowLocalidad["nombre_localidad"] . "</option>";
        }
    } else {
        // Si no hay localidades en la consulta, muestra un mensaje indicando que no hay localidades disponibles
        echo "<option value=''>No hay localidades disponibles</option>";
    }
    ?>

  </select>
  <div> <br> <input type="submit" value="Agregar"></div>
  </form>
  <h2>Áreas</h2>
  <table class="tabla-areas">
    <tr>
      <th>Código área</th>
      <th>Nombre área</th>
      <th>Editar</th>
      <th>Eliminar</th>
    </tr>
    <?php
$sql = "SELECT * FROM area";
// Ejecuta la consulta y guarda el resultado en la variable $result
$result = $conexion->query($sql);
// Verifica si hay filas en el resultado de la consulta
if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row["codigo_area"]. "</td>";
    echo "<td>";
    // Mostrar el nombre del área en un campo de texto editable
    echo "<form id='editar_form_" . $row["codigo_area"] . "' method='post' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "' onsubmit='return confirmarEditar(\"" . $row["codigo_area"] . "\");'>";
    echo "<input type='hidden' name='codigo_area' value='{$row["codigo_area"]}'>";
    echo "<input type='text' name='nuevo_nombre_area' value='{$row["nombre_area"]}' class='edit-input' required>";
    echo "<input type='hidden' name='editar_area' value='1'>"; // Este input oculto indica que la acción es editar
    echo "<td><input type='submit' value='Editar' class='edit-button'></td>"; // Cambia esto a un input de tipo submit
    echo "</form>";
    // Enlace para eliminar el área
    echo "<td><a href='?codigo=" . urlencode($row["codigo_area"]) . "' class='delete-link'>Eliminar</a></td>";
    echo "</tr>";
  }
} else {
  echo "0 resultados";
}
?>

<script>
  function confirmarEditar(codigo) {
    return confirm("¿Estás seguro de que deseas modificar el área " + codigo + "?");
  }
</script>

  </table> 
</body>
</html>

<?php
// Cierra la conexión a la base de datos.
$conexion->close();
?>