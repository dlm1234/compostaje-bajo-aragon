<?php
include("../../conexion.php");
include("../../verificar_sesion.php");


// Procesar la actualización del registro
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_modulo']) && isset($_POST['nombre_modulo']) && isset($_POST['nombre_fila']) && isset($_POST['codigo_area']) && isset($_POST['codigo_localidad']) && isset($_POST['id_lote'])) {
    // Recibir los datos del formulario
    $id_modulo = $_POST['id_modulo'];
    $nombre_modulo = $_POST['nombre_modulo'];
    $nombre_fila = $_POST['nombre_fila'];
    $codigo_area = $_POST['codigo_area'];
    $codigo_localidad = $_POST['codigo_localidad'];
    $id_lote = $_POST['id_lote'];

    // Consulta SQL para actualizar la composición de lote
    $sql_actualizar_composicion = "UPDATE composicion_modulo SET nombre_modulo = '$nombre_modulo', nombre_fila = '$nombre_fila', codigo_area = '$codigo_area', codigo_localidad = '$codigo_localidad', id_lote = '$id_lote' WHERE id_modulo = $id_modulo";

    // Ejecutar la consulta
    if ($conexion->query($sql_actualizar_composicion) === TRUE) {
        echo "Composición de lote actualizada correctamente.";
        header("location: ../adm_composicion_modulo.php");
    } else {
        echo "Error al actualizar la composición de lote: " . $conexion->error;
        exit();
    }
}


// Verificar si se ha recibido un ID de módulo en la URL
if(isset($_GET['id_modulo'])) {
    $id_modulo = $_GET['id_modulo'];

    // Consulta SQL para obtener los detalles del módulo seleccionado
    $sql_detalle_modulo = "SELECT * FROM composicion_modulo WHERE id_modulo = $id_modulo";
    $result_detalle_modulo = $conexion->query($sql_detalle_modulo);

    if ($result_detalle_modulo->num_rows > 0) {
        // Extraer los datos del módulo
        $row_modulo = $result_detalle_modulo->fetch_assoc();
        $id_modulo = $row_modulo["id_modulo"];
        $nombre_modulo = $row_modulo["nombre_modulo"];
        $nombre_fila = $row_modulo["nombre_fila"];
        $codigo_area = $row_modulo["codigo_area"];
        $codigo_localidad = $row_modulo["codigo_localidad"];
        $id_lote = $row_modulo["id_lote"];
    } else {
        echo "No se encontró ningún módulo con el ID proporcionado.";
        exit();
    }
} else {
    echo "N.";
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Composición de Lote</title>
    <link rel="stylesheet" href="../../estilos.css">
    <style>
    </style>
</head>
<body class="adm_composicion_modulo">
<header>
    <img src="../../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
    <img src="../../imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
</header>

<!-- Plantilla para la web por defecto, eliminar comentario, a partir de -->
<div class="botones">
    <a href="../../opciones.php" onclick="history.go()" class="botonatras"> <img src="../../imagenes/casita.png" alt="volver al inicio" width="20" height="20"></a>
    <a href="../../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
</div>

<main class="todo">
    <h2>Editar Composición de Lote</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="id_modulo">ID de Módulo:</label>
        <input type="text" id="id_modulo" name="id_modulo" value="<?php echo $id_modulo; ?>" readonly><br><br>

        <label for="nombre_modulo">Nombre de Módulo:</label>
        <select name="nombre_modulo" id="nombre_modulo">
            <?php
            // Consulta SQL para obtener las opciones de la tabla modulo
            $sql_modulo = "SELECT nombre_modulo FROM modulo";
            $result_modulo = $conexion->query($sql_modulo);

            // Iterar sobre los resultados y crear las opciones del desplegable
            while ($row_modulo = $result_modulo->fetch_assoc()) {
                $selected = ($row_modulo['nombre_modulo'] == $nombre_modulo) ? "selected" : "";
                echo "<option value='{$row_modulo['nombre_modulo']}' $selected>{$row_modulo['nombre_modulo']}</option>";
            }
            ?>
        </select><br><br>

        <label for="nombre_fila">Nombre de Fila:</label>
        <select name="nombre_fila" id="nombre_fila">
            <?php
            // Consulta SQL para obtener las opciones de la tabla fila
            $sql_fila = "SELECT nombre_fila FROM fila";
            $result_fila = $conexion->query($sql_fila);

            // Iterar sobre los resultados y crear las opciones del desplegable
            while ($row_fila = $result_fila->fetch_assoc()) {
                $selected = ($row_fila['nombre_fila'] == $nombre_fila) ? "selected" : "";
                echo "<option value='{$row_fila['nombre_fila']}' $selected>{$row_fila['nombre_fila']}</option>";
            }
            ?>
        </select><br><br>

        <label for="codigo_area">Código de Área:</label>
        <select name="codigo_area" id="codigo_area">
            <?php
            // Consulta SQL para obtener las opciones de la tabla area
            $sql_area = "SELECT codigo_area FROM area";
            $result_area = $conexion->query($sql_area);

            // Iterar sobre los resultados y crear las opciones del desplegable
            while ($row_area = $result_area->fetch_assoc()) {
                $selected = ($row_area['codigo_area'] == $codigo_area) ? "selected" : "";
                echo "<option value='{$row_area['codigo_area']}' $selected>{$row_area['codigo_area']}</option>";
            }
            ?>
        </select><br><br>

        <label for="codigo_localidad">Código de Localidad:</label>
        <select name="codigo_localidad" id="codigo_localidad">
            <?php
            // Consulta SQL para obtener las opciones de la tabla localidad
            $sql_localidad = "SELECT codigo_localidad FROM localidad";
            $result_localidad = $conexion->query($sql_localidad);

            // Iterar sobre los resultados y crear las opciones del desplegable
            while ($row_localidad = $result_localidad->fetch_assoc()) {
                $selected = ($row_localidad['codigo_localidad'] == $codigo_localidad) ? "selected" : "";
                echo "<option value='{$row_localidad['codigo_localidad']}' $selected>{$row_localidad['codigo_localidad']}</option>";
            }
            ?>
        </select><br><br>

        <label for="id_lote">ID de Lote:</label>
        <select name="id_lote" id="id_lote">
            <?php
            // Consulta SQL para obtener las opciones de la tabla lote
            $sql_lote = "SELECT id_lote FROM lote";
            $result_lote = $conexion->query($sql_lote);

            // Iterar sobre los resultados y crear las opciones del desplegable
            while ($row_lote = $result_lote->fetch_assoc()) {
                $selected = ($row_lote['id_lote'] == $id_lote) ? "selected" : "";
                echo "<option value='{$row_lote['id_lote']}' $selected>{$row_lote['id_lote']}</option>";
            }
            ?>
        </select><br><br>

        <input type="submit" value="Guardar Cambios">
    </form>
</main>

</body>
</html>