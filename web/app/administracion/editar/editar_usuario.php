<?php
include("../../conexion.php");
include("../../verificar_sesion.php");

// Verificar si se recibió el parámetro "nombre_usuario" en la URL
if (isset($_GET['nombre_usuario'])) {
    // Obtener el nombre de usuario de la URL
    $nombreUsuario = $_GET['nombre_usuario'];

    // Consulta SQL para obtener los datos del usuario específico
    $sql = "SELECT * FROM usuario WHERE nombre_usuario = '$nombreUsuario'";
    $result = $conexion->query($sql);

    // Verificar si se encontraron resultados
    if ($result->num_rows == 1) {
        // Obtener los datos del usuario
        $row = $result->fetch_assoc();
        $correoElectronico = $row['correo_electronico'];
        $rolTipoRol = $row['rol_tipo_rol'];
    } else {
        // Si no se encontraron resultados, redireccionar a la página de administración de usuarios
        header("Location: ../adm_usuario.php");
        exit;
    }
} else {
    // Si no se recibió el parámetro "nombre_usuario" en la URL, redireccionar a la página de administración de usuarios
    header("Location: ../adm_usuario.php");
    exit;
}

// Variable para almacenar el mensaje de error
$errorMensaje = "";

// Procesar la actualización de usuario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['correo_electronico']) && isset($_POST['rol_tipo_rol'])) {
    // Recibir los datos del formulario
    $correoElectronico = $_POST['correo_electronico'];
    $rolTipoRol = $_POST['rol_tipo_rol'];

    // Consulta SQL para actualizar los datos del usuario
    $sql = "UPDATE usuario SET correo_electronico='$correoElectronico', rol_tipo_rol='$rolTipoRol' WHERE nombre_usuario='$nombreUsuario'";

    // Ejecutar la consulta
    if ($conexion->query($sql) === TRUE) {
        // Redireccionar a la página de administración de usuarios
        header("Location: ../adm_usuario.php");
        exit;
    } else {
        echo "Error al actualizar el usuario: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Usuario</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../estilos.css">
</head>
<body class="editar_usuario">
    <header>
        <img src="../../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
        <img src="../../imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
    </header>
    <div class="botones">
        <a href="../../opciones.php" onclick="history.go()" class="botonatras"> <img src="../../imagenes/casita.png" alt="volver al inicio" width="20" height="20"></a>
        <a href="../../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
    </div>
    <h2>Editar Usuario</h2>
    <!-- Mostrar mensaje de error -->
    <?php if ($errorMensaje !== ""): ?>
        <div class="error"><?php echo $errorMensaje; ?></div>
    <?php endif; ?>
    <form action="" method="post">
        <label for="nombre_usuario">Nombre de Usuario:</label><br>
        <input type="text" id="nombre_usuario" name="nombre_usuario" value="<?php echo $nombreUsuario; ?>" readonly><br>
        <label for="correo_electronico">Correo Electrónico:</label><br>
        <input type="email" id="correo_electronico" name="correo_electronico" value="<?php echo $correoElectronico; ?>" required><br>
        <label for="rol_tipo_rol">Rol:</label><br>
        <select id="rol_tipo_rol" name="rol_tipo_rol" required>
            <?php
            $sql_roles = "SELECT tipo_rol FROM rol";
            $result_roles = $conexion->query($sql_roles);

            if ($result_roles->num_rows > 0) {
                while($row = $result_roles->fetch_assoc()) {
                    $rol = $row["tipo_rol"];
                    $selected = ($rol === $rolTipoRol) ? 'selected' : '';
                    echo "<option value='$rol' $selected>$rol</option>";
                }
            }
            ?>
        </select><br>
        <button type="submit">Guardar Cambios</button>
    </form>
</body>
</html>
