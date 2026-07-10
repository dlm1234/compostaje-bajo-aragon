<?php
// Iniciar sesión para usar variables de sesión
include("../verificar_sesion.php");
include("../permiso_rol_lectura.php");

$error_message = ''; // Variable para almacenar mensajes de error

// Verificar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Incluir el script de conexión a la base de datos
    include("../conexion.php");

    // Sanitizar las entradas para prevenir inyección SQL
    $fecha = $conexion->real_escape_string($_POST['fecha']);
    $codigoArea = $conexion->real_escape_string($_POST['codigo_area']);

    // Preparar la consulta SQL para obtener la localidad y área correspondientes al código de área
    $sql = "SELECT l.nombre_localidad, a.nombre_area, l.codigo_localidad FROM area a INNER JOIN localidad l ON a.codigo_localidad = l.codigo_localidad WHERE a.codigo_area = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $codigoArea);
    // Intentar ejecutar la consulta
    if ($stmt->execute()) {
        $result = $stmt->get_result();

        // Comprobar si se obtuvieron filas
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['fecha'] = $fecha;
            $_SESSION['codigoLote'] = $codigoArea;
            $_SESSION['localidad'] = $row['nombre_localidad'];
            $_SESSION['area'] = $row['nombre_area'];
            $_SESSION['codigo_localidad'] = $row['codigo_localidad'];
            // Redirigir a la página del segundo formulario
            header('Location: introducir.php');
            exit();
        } else {
            $error_message = "No se encontraron resultados para el código de área proporcionado.";
        }
    } else {
        $error_message = "Error al ejecutar la consulta: " . $stmt->error;
    }

    // Cerrar la declaración y la conexión
    $stmt->close();
    $conexion->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Búsqueda</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body class="busqueda">
<header>
    <img src="../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
    <img src="../imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
</header>
<div class="botones">
    <a href="../opciones.php" onclick="history.go()" class="botonatras"> <img src="../imagenes/casita.png" alt="volver al inicio" width="20" height="20"></a>
    <a href="../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
</div>

<!-- Mostrar mensaje de error si existe -->
<?php if (!empty($error_message)): ?>
    <p class="error"><?php echo $error_message; ?></p>
<?php endif; ?>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="fecha">Fecha:</label>
    <input type="date" id="fecha" name="fecha" value="<?php echo date('Y-m-d'); ?>">

    <label for="codigoArea">Código de Área:</label>
    <select id="codigoArea" name="codigo_area" required>
        <option value="">Seleccionar código de área</option>
        <?php
        // Obtener los códigos de área de la base de datos y mostrarlos en el desplegable
        include("../conexion.php");
        $query = "SELECT codigo_area FROM area";
        $result = $conexion->query($query);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['codigo_area'] . "'>" . $row['codigo_area'] . "</option>";
            }
        }
        ?>
    </select>

    <button type="submit">Buscar</button>
</form>
<!-- Resto del código HTML aquí... -->
</body>
</html>