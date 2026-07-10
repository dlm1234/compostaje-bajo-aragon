<?php
include("../conexion.php");
include("../verificar_sesion.php");

// Variables para los filtros
$localidad = isset($_GET['localidad']) ? $_GET['localidad'] : '';
$area = isset($_GET['area']) ? $_GET['area'] : '';
$fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : '';
$fecha_fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : '';
$incidencia = isset($_GET['incidencia']) ? $_GET['incidencia'] : '';
$accion = isset($_GET['accion']) ? $_GET['accion'] : '';
$usuario = isset($_GET['usuario']) ? $_GET['usuario'] : '';

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filtrar Datos</title>
    <link rel="stylesheet" href="../estilos.css">
    <style>
        /* Estilos específicos para el formulario de búsqueda */
        form {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 50px rgba(0, 0, 0, 0.1);
            background-color: #f2d6b3;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input,
        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
            background-color: #f7ebdf;
            border-radius: 7px;
            border: 1px solid #402606;
        }

        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
            background-color: #f7ebdf;
            border-radius: 7px;
            border: 1px solid #402606;
        }

        .submit-button {
            background-color: #aa3e51;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        .submit-button:hover {
            background-color: #5c3c22;
        }
        button {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            background-color: #d9534f;
            color: #fff;
        }
    </style>
</head>

<body>
    <header>
        <img src="../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
        <img src="../imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
    </header>

    <div class="botones">
        <a href="../opciones.php" onclick="history.go()" class="botonatras"> <img src="../imagenes/casita.png" alt="volver al inicio" width="20" height="20"></a>
        <a href="../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
    </div>

    <!-- Formulario de búsqueda -->
    <form action="ver_datos.php" method="GET">
        <!-- Campo de localidad -->
        <label for="localidad">Localidad:</label>
        <select name="localidad" id="localidad">
            <option value="">Seleccionar localidad</option>
            <?php
            // Consulta SQL para obtener las localidades
            $query = "SELECT codigo_localidad, nombre_localidad FROM localidad";
            $result = $conexion->query($query);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['codigo_localidad'] . "'";
                    if ($row['codigo_localidad'] == $localidad) {
                        echo " selected";
                    }
                    echo ">" . $row['nombre_localidad'] . "</option>";
                }
            }
            ?>
        </select>

        <!-- Campo de área -->
        <label for="area">Área:</label>
        <select name="area" id="area">
            <option value="">Seleccionar área</option>
            <?php
            // Consulta SQL para obtener los códigos y nombres de área
            $query = "SELECT CONCAT(codigo_area, ' - ', nombre_area) AS area_completa, codigo_area FROM area";
            $result = $conexion->query($query);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['codigo_area'] . "'";
                    if ($row['codigo_area'] == $area) {
                        echo " selected";
                    }
                    echo ">" . $row['area_completa'] . "</option>";
                }
            }
            ?>
        </select>

        <!-- Campo de fecha de inicio -->
        <label for="fecha_inicio">Fecha de inicio:</label>
        <input type="date" name="fecha_inicio" id="fecha_inicio" value="<?php echo $fecha_inicio; ?>">

        <!-- Campo de fecha de fin -->
        <label for="fecha_fin">Fecha de fin:</label>
        <input type="date" name="fecha_fin" id="fecha_fin" value="<?php echo $fecha_fin; ?>">

        <!-- Campo de incidencias -->
        <label for="incidencia">Incidencia:</label>
        <select name="incidencia" id="incidencia">
            <option value="">Seleccionar incidencia</option>
            <?php
            // Consulta SQL para obtener las incidencias
            $query = "SELECT nombre_incidencia FROM incidencia";
            $result = $conexion->query($query);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['nombre_incidencia'] . "'";
                    if ($row['nombre_incidencia'] == $incidencia) {
                        echo " selected";
                    }
                    echo ">" . $row['nombre_incidencia'] . "</option>";
                }
            }
            ?>
        </select>

        <!-- Campo de acciones -->
        <label for="accion">Acción:</label>
        <select name="accion" id="accion">
            <option value="">Seleccionar acción</option>
            <?php
            // Consulta SQL para obtener las acciones
            $query = "SELECT nombre_accion FROM accion";
            $result = $conexion->query($query);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['nombre_accion'] . "'";
                    if ($row['nombre_accion'] == $accion) {
                        echo " selected";
                    }
                    echo ">" . $row['nombre_accion'] . "</option>";
                }
            }
            ?>
        </select>

        <!-- Campo de usuarios -->
        <label for="usuario">Usuario:</label>
        <select name="usuario" id="usuario">
            <option value="">Seleccionar usuario</option>
            <?php
            // Consulta SQL para obtener los usuarios
            $query = "SELECT nombre_usuario FROM usuario";
            $result = $conexion->query($query);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['nombre_usuario'] . "'";
                    if ($row['nombre_usuario'] == $usuario) {
                        echo " selected";
                    }
                    echo ">" . $row['nombre_usuario'] . "</option>";
                }
            }
            ?>
        </select>

        <!-- Botón de enviar -->
        <input type="submit" value="Filtrar" class="submit-button">
    </form>

    <?php
// Consulta SQL para obtener los datos filtrados
$query = "SELECT e.*, a.nombre_area, l.fecha_apertura, l.fecha_cierre, u.nombre_usuario
        FROM estado e
        INNER JOIN composicion_modulo cm ON e.id_modulo = cm.id_modulo
        INNER JOIN area a ON cm.codigo_area = a.codigo_area
        INNER JOIN lote l ON e.id_lote = l.id_lote
        INNER JOIN usuario u ON e.nombre_usuario = u.nombre_usuario
        WHERE 1 ";

// Aplicar filtros si se han proporcionado
if (!empty($localidad)) {
    $query .= "AND cm.codigo_localidad = '$localidad' ";
}
if (!empty($area)) {
    $query .= "AND cm.codigo_area = '$area' ";
}
if (!empty($lote)) {
    $query .= "AND e.id_lote = '$lote' ";
}
if (!empty($fecha_inicio)) {
    $query .= "AND e.fecha_estado >= '$fecha_inicio' ";
}
if (!empty($fecha_fin)) {
    $query .= "AND e.fecha_estado <= '$fecha_fin' ";
}
if (!empty($usuario)) {
    $query .= "AND u.nombre_usuario = '$usuario' ";
}

$result = $conexion->query($query);

echo "<table border='1'>
        <tr>
            <th>ID Estado</th>
            <th>Fecha de Estado</th>
            <th>Temperatura Izquierda</th>
            <th>Temperatura Centro</th>
            <th>Temperatura Derecha</th>
            <th>Temperatura Externa</th>
            <th>Humedad</th>
            <th>Observaciones</th>
            <th>Llenado</th>
            <th>Automático/Manual</th>
            <th>Nombre Usuario</th>
            <th>Nombre Área</th>
            <th>Fecha de Apertura de Lote</th>
            <th>Fecha de Cierre de Lote</th>";
            
// Mostrar la columna "Acciones" solo si el usuario es administrador
if ($_SESSION['rol_tipo_rol'] === 'admin') {
    echo "<th>Acciones</th>";
}

echo "</tr>";


// Logica del boton eliminar registro
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['eliminar_id'])) {
    $id_estado = $_POST['eliminar_id'];
    
    // Eliminar registros relacionados en la tabla accion_lote
    $query = "DELETE FROM accion_lote WHERE id_estado IN (SELECT id_estado FROM estado WHERE id_estado = '$id_estado')";
    $conexion->query($query);
    
    // Eliminar registros relacionados en la tabla incidencia_lote
    $query = "DELETE FROM incidencia_lote WHERE id_estado IN (SELECT id_estado FROM estado WHERE id_estado = '$id_estado')";
    $conexion->query($query);
    
    // Eliminar el registro en la tabla estado
    $query = "DELETE FROM estado WHERE id_estado = '$id_estado'";
    $conexion->query($query);
}


while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>" . $row["id_estado"] . "</td>
            <td>" . $row["fecha_estado"] . "</td>
            <td>" . $row["temperatura_izquierda"] . "</td>
            <td>" . $row["temperatura_centro"] . "</td>
            <td>" . $row["temperatura_derecha"] . "</td>
            <td>" . $row["temperatura_externa"] . "</td>
            <td>" . $row["humedad"] . "</td>
            <td>" . $row["observaciones"] . "</td>
            <td>" . $row["llenado"] . "</td>
            <td>" . $row["automatico_manual"] . "</td>
            <td>" . $row["nombre_usuario"] . "</td>
            <td>" . $row["nombre_area"] . "</td>
            <td>" . $row["fecha_apertura"] . "</td>
            <td>" . $row["fecha_cierre"] . "</td>";
    
    // Mostrar el botón de eliminar solo si el usuario es administrador
    if ($_SESSION['rol_tipo_rol'] === 'admin') {
        echo "<td><form method='POST'><input type='hidden' name='eliminar_id' value='" . $row["id_estado"] . "'><button type='submit'>Eliminar</button></form></td>";
    }
    
    
    echo "</tr>";
}
echo "</table>";
    ?>
</body>
</html>