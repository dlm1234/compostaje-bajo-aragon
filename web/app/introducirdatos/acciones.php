<?php
// Parámetros de conexión
include("../conexion.php");
include("../verificar_sesion.php");
include("../permiso_rol_lectura.php");

// Obtener el id_estado e id_lote de la URL
if(isset($_GET['id_estado']) && isset($_GET['id_lote'])) {
    // Recuperar los valores de id_estado e id_lote
    $id_estado = $_GET['id_estado'];
    $id_lote = $_GET['id_lote'];

} else {
    // Manejar el caso en el que los parámetros no estén presentes en la URL
    echo "No se han pasado los parámetros id_estado e id_lote en la URL";
}

// Obtener las acciones de la base de datos
$query = "SELECT nombre_accion FROM accion";
$result = mysqli_query($conexion, $query);
$acciones = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../estilos.css">
    <title>Acciones</title>
    <style>
        #campos_cosechar{

        }
    </style>
</head>
<body class="acciones">
    <header>
        <img src="../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
        <img src="../imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
    </header>
    <div class="botones">
        <a href="../opciones.php" onclick="history.go()" class="botonatras">
            <img src="../imagenes/casita.png" alt="volver al inicio" width="20" height="20">
        </a>
        <a href="../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
    </div>

   

    <form action="guardar_acciones.php" method="post">
    <div class="section-title"><h3>Acciones</h3></div>
        <?php foreach ($acciones as $accion) : ?>
            <input type="checkbox" name="accion[]" value="<?php echo $accion['nombre_accion']; ?>"
                   <?php if ($accion['nombre_accion'] === 'Cosechar') echo 'onclick="mostrarCampos()"'; ?>>
            <?php echo $accion['nombre_accion']; ?><br>
        <?php endforeach; ?>
       

        <div id="campos_cosechar" style="display: none;">
            Compost: <input type="text" name="compost"><br>
            Residuo: <input type="text" name="residuo"><br>
            Malla:   <input type="text" name="malla"><br>
        </div>
        
        <input type="hidden" id="fecha" name="fecha" value="<?php echo date('Y-m-d'); ?>">
        <input type="hidden" name="id_estado" value="<?php echo $id_estado; ?>">
        <input type="hidden" name="id_lote" value="<?php echo $id_lote; ?>">

        <div>
            <button class="submit-button" type="submit"><h3>Enviar</h3></button>
        </div>
    </form>

    <script>
        function mostrarCampos() {
            var checkbox = document.querySelector('input[name="accion[]"][value="Cosechar"]');
            var camposCosechar = document.getElementById('campos_cosechar');

            if (checkbox.checked) {
                camposCosechar.style.display = 'block';
            } else {
                camposCosechar.style.display = 'none';
            }
        }
    </script>
</body>
</html>