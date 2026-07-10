<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administracion composicion modulo</title>
    <link rel="stylesheet" href="../estilos.css">
    <style>

    </style>
</head>
<body class="adm_composicion_modulo">
    <header>
        <img src="../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
        <img src="../imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
    </header>

    <!-- PLantilla para la web por defecto, eliminar comentario, a partir de -->
    <div class="botones">
    <a href="../opciones.php" onclick="history.go()" class="botonatras"> <img src="../imagenes/casita.png" alt="volver al inicio" width="20" height="20"></a>
        <a href="../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
    </div>
    <!-- Si necesitas el main, déjalo y agrega los estilos en estilos.css ORDENADAMENTE!!!! -->
    <main class="todo">
        <?php
         // Incluye el archivo "conexion.php", para establecer una conexión con la base de datos.
         include("../conexion.php");
 
         // Incluye el archivo "verificar_sesion.php", para verificar si un usuario ha iniciado sesión en la aplicación web.
         include("../verificar_sesion.php");
         include("../permiso_rol_maestro.php");
         // Procesar eliminación de lote
         if (isset($_GET['eliminar_lote'])) {
             // Recibir el ID del lote desde la URL
             $id_lote = $_GET['eliminar_lote'];
 
             // Consulta SQL para eliminar lote basándose en el ID del lote
             $sql_eliminar_lote = "DELETE FROM lote WHERE id_lote = '$id_lote'";
 
             // Ejecutar la consulta
             if ($conexion->query($sql_eliminar_lote) === TRUE) {
 
             } else {
                 echo "Error al eliminar el lote: " . $conexion->error;
             }
         }
        // Procesar eliminación de composición de lote
        if (isset($_GET['eliminar_composicion'])) {
            // Recibir los datos de la composición del lote desde la URL
            $id_modulo = $_GET['eliminar_composicion'];
            $nombre_modulo = $_GET['nombre_modulo'];
            $nombre_fila = $_GET['nombre_fila'];
            $codigo_area = $_GET['codigo_area'];
            $codigo_localidad = $_GET['codigo_localidad'];
            $id_lote = $_GET['id_lote'];

            // Consulta SQL para eliminar composición de lote basándose en los valores recibidos
            $sql_eliminar_composicion = "DELETE FROM composicion_modulo WHERE id_modulo = ? AND nombre_modulo = ? AND nombre_fila = ? AND codigo_area = ? AND codigo_localidad = ? AND id_lote = ?";

            // Preparar la consulta
            $stmt = $conexion->prepare($sql_eliminar_composicion);

            // Vincular parámetros
            $stmt->bind_param("issssi", $id_modulo, $nombre_modulo, $nombre_fila, $codigo_area, $codigo_localidad, $id_lote);

            // Ejecutar la consulta
            if ($stmt->execute()) {
                echo "Composición de lote eliminada correctamente.";
            } else {
                echo "Error al eliminar la composición de lote: " . $stmt->error;
            }

            // Cerrar la declaración
            $stmt->close();
        }

        // Procesar inserción de nueva composición de lote
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre_modulo']) && isset($_POST['nombre_fila']) && isset($_POST['codigo_area']) && isset($_POST['codigo_localidad']) && isset($_POST['id_lote'])) {
            // Recibir los datos del formulario
            $nombre_modulo = $_POST['nombre_modulo'];
            $nombre_fila = $_POST['nombre_fila'];
            $codigo_area = $_POST['codigo_area'];
            $nombre_localidad = $_POST['codigo_localidad'];
            $id_lote = $_POST['id_lote'];

            // Consulta SQL para insertar la nueva composición de lote
            $sql_nueva_composicion = "INSERT INTO composicion_modulo (nombre_modulo, nombre_fila, codigo_area, codigo_localidad, id_lote) VALUES ('$nombre_modulo', '$nombre_fila', '$codigo_area', '$nombre_localidad', '$id_lote')";

            // Ejecutar la consulta
            if ($conexion->query($sql_nueva_composicion) === TRUE) {
                ;
            } else {
                echo "Error al agregar la nueva composición de lote: " . $conexion->error;
            }
        }
        ?>
        <div class="tablas">
            <h2>Tabla de Composición de Lotes</h2>
            <table class="lotes-tablas">
                <tr>
                    <th>ID de Módulo</th>
                    <th>Nombre de Módulo</th>
                    <th>Nombre de Fila</th>
                    <th>Código de Área</th>
                    <th>Código de Localidad</th>
                    <th>ID de Lote</th>
                    <th>Acciones</th>
                </tr>
                <?php
                // Consulta SQL para seleccionar la composición de los módulos
                $sql_composicion = "SELECT id_modulo, nombre_modulo, nombre_fila, codigo_area, codigo_localidad, id_lote FROM composicion_modulo";
                $result_composicion = $conexion->query($sql_composicion);

                if ($result_composicion->num_rows > 0) {
                    // Mostrar datos de cada composición de módulo
                    while($row_composicion = $result_composicion->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row_composicion["id_modulo"]. "</td>";
                        echo "<td>" . $row_composicion["nombre_modulo"]. "</td>";
                        echo "<td>" . $row_composicion["nombre_fila"]. "</td>";
                        echo "<td>" . $row_composicion["codigo_area"]. "</td>";
                        echo "<td>" . $row_composicion["codigo_localidad"]. "</td>";
                        echo "<td>" . $row_composicion["id_lote"]. "</td>";
                        echo "<td><a class='enlace-editar' href='editar/editar_composicion.php?id_modulo={$row_composicion["id_modulo"]}&nombre_modulo={$row_composicion["nombre_modulo"]}&nombre_fila={$row_composicion["nombre_fila"]}&codigo_area={$row_composicion["codigo_area"]}&codigo_localidad={$row_composicion["codigo_localidad"]}&id_lote={$row_composicion["id_lote"]}'>Editar</a>  <a class='enlace-eliminar' href='?eliminar_composicion=".urlencode($row_composicion["id_modulo"])."&nombre_modulo=".urlencode($row_composicion["nombre_modulo"])."&nombre_fila=".urlencode($row_composicion["nombre_fila"])."&codigo_area=".urlencode($row_composicion["codigo_area"])."&codigo_localidad=".urlencode($row_composicion["codigo_localidad"])."&id_lote={$row_composicion["id_lote"]}'>Eliminar</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No hay composición de módulos disponibles</td></tr>";
                }
                ?>
            </table>
        </div>


        <div class="tablass">
            <h2>Agregar Composición de Lote</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <label for="nombre_modulo">Nombre de Módulo:</label><br>
                <select id="nombre_modulo" name="nombre_modulo">
                    <?php
                    // Obtener nombres de módulo de la tabla "modulo"
                    $sql_modulos = "SELECT * FROM modulo"; // Cambio aquí
                    $result_modulos = $conexion->query($sql_modulos);

                    if ($result_modulos->num_rows > 0) {
                        while ($row_modulo = $result_modulos->fetch_assoc()) {
                            echo "<option value='" . $row_modulo["nombre_modulo"] . "'>" . $row_modulo["nombre_modulo"] . "</option>";
                        }
                    } else {
                        echo "<option value=''>No hay módulos disponibles</option>";
                    }
                    ?>
                </select><br>
                <label for="nombre_fila">Nombre de Fila:</label><br>
                <select id="nombre_fila" name="nombre_fila">
                    <?php
                    // Obtener nombres de filas de la tabla "fila"
                    $sql_filas = "SELECT * FROM fila";
                    $result_filas = $conexion->query($sql_filas);

                    if ($result_filas->num_rows > 0) {
                        while ($row_fila = $result_filas->fetch_assoc()) {
                            echo "<option value='" . $row_fila["nombre_fila"] . "'>" . $row_fila["nombre_fila"] . "</option>";
                        }
                    } else {
                        echo "<option value=''>No hay filas disponibles</option>";
                    }
                    ?>
                </select><br>
                <label for="codigo_area">Código de Área:</label><br>
                <select id="codigo_area" name="codigo_area">
                    <?php
                    // Obtener códigos de área de la tabla "area"
                    $sql_areas = "SELECT * FROM area";
                    $result_areas = $conexion->query($sql_areas);

                    if ($result_areas->num_rows > 0) {
                        while ($row_area = $result_areas->fetch_assoc()) {
                            echo "<option value='" . $row_area["codigo_area"] . "'>" . $row_area["codigo_area"] . "</option>";
                        }
                    } else {
                        echo "<option value=''>No hay áreas disponibles</option>";
                    }
                    ?>
                </select><br>
                <label for="codigo_localidad">Nombre de Localidad:</label><br>
                <select id="codigo_localidad" name="codigo_localidad">
                    <?php
                    // Obtener nombres de localidad de la tabla "localidad"
                    $sql_localidades = "SELECT * FROM localidad";
                    $result_localidades = $conexion->query($sql_localidades);

                    if ($result_localidades->num_rows > 0) {
                        while ($row_localidad = $result_localidades->fetch_assoc()) {
                            echo "<option value='" . $row_localidad["codigo_localidad"] . "'>" . $row_localidad["codigo_localidad"] . "</option>";
                        }
                    } else {
                        echo "<option value=''>No hay localidades disponibles</option>";
                    }
                    ?>
                </select><br>
                <label for="id_lote">ID de Lote:</label><br>
                <select id="id_lote" name="id_lote">
                    <?php
                    // Consulta SQL para seleccionar todos los lotes
                    $sql_lotes_composicion = "SELECT * FROM lote";
                    $result_lotes_composicion = $conexion->query($sql_lotes_composicion);

                    if ($result_lotes_composicion->num_rows > 0) {
                        // Mostrar datos de cada lote en el desplegable
                        while ($row_lote_composicion = $result_lotes_composicion->fetch_assoc()) {
                            echo "<option value='" . $row_lote_composicion["id_lote"] . "'>" . $row_lote_composicion["id_lote"] . "</option>";
                        }
                    } else {
                        echo "<option value=''>No hay lotes disponibles</option>";
                    }
                    ?>
                </select><br>
                <input type="submit" value="Agregar">
            </form>
        </div>
    </main>
</body>
</html>