<?php
// Incluye el archivo "conexion.php", para establecer una conexión con la base de datos.
include("../conexion.php");

// Incluye el archivo "verificar_sesion.php", para verificar si un usuario ha iniciado sesión en la aplicación web.
include("../verificar_sesion.php");
include("../permiso_rol_maestro.php");

$errorMensaje = ""; // Variable para almacenar el mensaje de error
$nombreUsuarioNuevo = "";
$correoElectronico = "";
$rolTipoRol = "";

// Procesar eliminación de usuario
if (isset($_GET['nombre_usuario'])) {
    // Recibir el nombre de usuario desde la URL
    $nombreUsuario = $_GET['nombre_usuario'];

    // Consulta SQL para eliminar basándose en el nombre de usuario
    $sql = "DELETE FROM usuario WHERE nombre_usuario = '$nombreUsuario'";

    // Ejecutar la consulta
    if ($conexion->query($sql) === TRUE) {
    } else {
        echo "Error al eliminar el usuario: " . $conexion->error;
    }
}

// Procesar inserción de nuevo usuario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre_usuario']) && isset($_POST['correo_electronico']) && isset($_POST['clave']) && isset($_POST['rol_tipo_rol'])) {
    // Recibir los datos del formulario
    $nombreUsuarioNuevo = $_POST['nombre_usuario'];
    $correoElectronico = $_POST['correo_electronico'];
    $clave = $_POST['clave'];
    $confirmarClave = $_POST['confirmar_clave'];
    $rolTipoRol = $_POST['rol_tipo_rol'];

    // Verificar si la contraseña cumple con los requisitos
    if (!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{10,}$/', $clave)) {
        $errorMensaje = "La contraseña debe contener al menos una mayúscula, una minúscula, un número y tener una longitud mínima de 10 caracteres";
    } elseif ($clave !== $confirmarClave) { // Verificar si las contraseñas coinciden
        $errorMensaje = "Las contraseñas no coinciden";
    } else {
        // Verificar si el nombre de usuario ya existe
        $sql = "SELECT * FROM usuario WHERE nombre_usuario = '$nombreUsuarioNuevo'";
        $result = $conexion->query($sql);
        if ($result->num_rows > 0) {
            $errorMensaje = "El nombre de usuario ya existe";
        } else {
            // Verificar si el correo electrónico ya existe
            $sql = "SELECT * FROM usuario WHERE correo_electronico = '$correoElectronico'";
            $result = $conexion->query($sql);
            if ($result->num_rows > 0) {
                $errorMensaje = "El correo electrónico ya está registrado";
            } else {
                // Hashear la contraseña antes de guardarla
                $clave = password_hash($clave, PASSWORD_DEFAULT);

                // Consulta SQL para insertar el nuevo usuario
                $sql = "INSERT INTO usuario (nombre_usuario, correo_electronico, clave, rol_tipo_rol) VALUES ('$nombreUsuarioNuevo', '$correoElectronico', '$clave', '$rolTipoRol')";

                // Ejecutar la consulta
                if ($conexion->query($sql) === TRUE) {
                    // Redirigir a la misma página para evitar reenvío del formulario
                    header("Location: " . $_SERVER['PHP_SELF']);
                    exit;
                } else {
                    echo "Error al agregar el nuevo usuario: " . $conexion->error;
                }
            }
        }
    }
}

// Obtener los tipos de roles disponibles de la base de datos
$sql_roles = "SELECT tipo_rol FROM rol";
$result_roles = $conexion->query($sql_roles);
$roles_disponibles = array();

if ($result_roles->num_rows > 0) {
    while($row = $result_roles->fetch_assoc()) {
        $roles_disponibles[] = $row["tipo_rol"];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tabla de Usuarios</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../estilos.css">
</head>
<body class="adm_usuario">
  <header>
    <img src="../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
    <img src="../imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
  </header>
    <div class="botones">
    <a href="../opciones.php" onclick="history.go()" class="botonatras"> <img src="../imagenes/casita.png" alt="volver al inicio" width="20" height="20"></a>
        <a href="../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
    </div>
  <h2>Usuarios</h2>
  <table>
    <tr>
      <th>Nombre de Usuario</th>
      <th>Correo Electrónico</th>
      <th>Rol</th>
      <th>Acciones</th>
    </tr>
    <?php
    $sql = "SELECT * FROM usuario";
    $result = $conexion->query($sql);

    // Verifica si el resultado de la consulta tiene más de 0 filas.
    if ($result->num_rows > 0) {
        // Itera sobre cada fila del resultado y muestra los datos en una tabla.
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["nombre_usuario"]. "</td>"; 
            echo "<td>" . $row["correo_electronico"]. "</td>"; 
            echo "<td>" . $row["rol_tipo_rol"]. "</td>"; 
            // Añadir un enlace para eliminar el usuario, pasando el nombre de usuario como parámetro en la URL.
            echo "<td><a href='?nombre_usuario=".urlencode($row["nombre_usuario"])."' class='delete-link'>Eliminar</a>  <a href='editar/editar_usuario.php?nombre_usuario=".urlencode($row["nombre_usuario"])."' class='edit-link'>Editar</a></td>";
            echo "</tr>";
        }
    } else {
        // Si no hay resultados en la consulta, muestra un mensaje indicando que no se encontraron resultados.
        echo "<tr><td colspan='4'>0 resultados</td></tr>";
    }
    ?>
  </table>
  <h2>Agregar nuevo usuario</h2>
  <!-- Mostrar mensaje de error -->
  <?php if ($errorMensaje !== ""): ?>
    <div class="error"><?php echo $errorMensaje; ?></div>
  <?php endif; ?>
  <form action="" method="post">
    <label for="nombre_usuario">Nombre de Usuario:</label><br>
    <input type="text" id="nombre_usuario" name="nombre_usuario" value="<?php echo $nombreUsuarioNuevo; ?>" required><br>
    <label for="correo_electronico">Correo Electrónico:</label><br>
    <input type="email" id="correo_electronico" name="correo_electronico" value="<?php echo $correoElectronico; ?>" required><br>
    <label for="clave">Contraseña:</label><br>
    <input type="password" id="clave" name="clave" required><br>
    <label for="confirmar_clave">Confirmar Contraseña:</label><br>
    <input type="password" id="confirmar_clave" name="confirmar_clave" required><br>
    <label for="rol_tipo_rol">Rol:</label><br>
    <select id="rol_tipo_rol" name="rol_tipo_rol" required>
        <?php foreach ($roles_disponibles as $rol): ?>
            <option value="<?php echo $rol; ?>"><?php echo $rol; ?></option>
        <?php endforeach; ?>
    </select><br>
    <input type="submit" value="Agregar Usuario" class="agregar-button">
  </form>
</body>
</html>
