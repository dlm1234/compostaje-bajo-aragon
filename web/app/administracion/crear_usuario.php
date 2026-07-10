<?php

include("conexion.php");
include("../permiso_rol_maestro.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_usuario = isset($_POST['nombre_usuario']) ? mysqli_real_escape_string($conexion, $_POST['nombre_usuario']) : "";
    $correo_electronico = isset($_POST['correo_electronico']) ? mysqli_real_escape_string($conexion, $_POST['correo_electronico']) : "";
    $clave = isset($_POST['clave']) ? password_hash($_POST['clave'], PASSWORD_DEFAULT) : "";
    $rol_tipo_rol = isset($_POST['rol_tipo_rol']) ? mysqli_real_escape_string($conexion, $_POST['rol_tipo_rol']) : "";

    $consulta = "INSERT INTO `usuario` (nombre_usuario, correo_electronico, clave, rol_tipo_rol) VALUES ('$nombre_usuario', '$correo_electronico', '$clave', '$rol_tipo_rol')";
    $resultado = mysqli_query($conexion, $consulta);
    if ($resultado) {
        echo "<h1>Usuario registrado exitosamente</h1>";
    } else {
        echo "Error en la consulta: " . mysqli_error($conexion);
    }

    mysqli_close($conexion);
} else {
    echo "Acceso no válido.";
}
?>