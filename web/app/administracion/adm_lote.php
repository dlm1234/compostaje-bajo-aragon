<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Lotes</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body class="adm_lote">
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

    <main class="formulario_lote">
        <?php
        // Incluye el archivo "conexion.php", para establecer una conexión con la base de datos.
        include("../conexion.php");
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

        // Procesar inserción de nuevo lote
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['fecha_apertura']) && isset($_POST['fecha_cierre'])) {
            // Recibir los datos del formulario
            $fecha_apertura = $_POST['fecha_apertura'];
            $fecha_cierre = $_POST['fecha_cierre'];

            // Consulta SQL para insertar el nuevo lote
            $sql_nuevo_lote = "INSERT INTO lote (fecha_apertura, fecha_cierre) VALUES ('$fecha_apertura', '$fecha_cierre')";

            // Ejecutar la consulta
            if ($conexion->query($sql_nuevo_lote) === TRUE) {
                ;
            } else {
                echo "Error al agregar el nuevo lote: " . $conexion->error;
            }
        }
        ?>
        <div class="tablas">
            <h2>Lotes</h2>
            <table>
                <tr>
                    <th>ID de Lote</th>
                    <th>Fecha de Apertura</th>
                    <th>Fecha de Cierre</th>
                    <th>Acciones</th>
                </tr>
                <?php
                // Consulta SQL para seleccionar todos los lotes
                $sql = "SELECT * FROM lote";
                $result = $conexion->query($sql);

                if ($result->num_rows > 0) {
                    // Mostrar datos de cada lote
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id_lote"]. "</td>";
                        echo "<td>" . $row["fecha_apertura"]. "</td>";
                        echo "<td>" . $row["fecha_cierre"]. "</td>";
                        echo "<td><a class='editar' href='editar/editar_lote.php?id={$row["id_lote"]}&fecha_apertura={$row["fecha_apertura"]}&fecha_cierre={$row["fecha_cierre"]}'>Editar</a>  <a class='eliminar' href='?eliminar_lote={$row["id_lote"]}'>Eliminar</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No hay lotes disponibles</td></tr>";
                }
                ?>
                
            </table>
        </div>
        <div class="tablass">
            <h2>Agregar Nuevo Lote</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <label for="fecha_apertura">Fecha de Apertura:</label><br>
                <input type="date" class="fecha_apertura" name="fecha_apertura"><br>
                <label for="fecha_cierre">Fecha de Cierre:</label><br>
                <input type="date" class="fecha_cierre" name="fecha_cierre"><br>
                <input type="submit" value="Agregar">
            </form>
        </div>
    </main>
</body>
</html>
