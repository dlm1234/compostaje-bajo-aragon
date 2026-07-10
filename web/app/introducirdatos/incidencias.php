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

// Obtener las incidencias de la base de datos
$query = "SELECT nombre_incidencia FROM incidencia";
$result = mysqli_query($conexion, $query);
$incidencias = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../estilos.css">
    <title>Incidencias</title>
</head>
<body class="incidencias">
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
    <form action="guardar_incidencias.php" method="post" enctype="multipart/form-data">
    <div class="section-title"><h3>Incidencias</h3></div>
    <?php foreach ($incidencias as $incidencia) : ?>
        <input type="checkbox" name="incidencia[]" value="<?php echo $incidencia['nombre_incidencia']; ?>"
               <?php?>
        <?php echo $incidencia['nombre_incidencia']; ?><br>
    <?php endforeach; ?>
        

        <!-- Subir archivos de cámara-->
        <div class="form-group">
            <label for="photo">Subir archivos (cámaras)</label>
            <input type="file" id="photo" name="photo" accept="image/jpeg, image/jpg">
        </div>

        <input type="hidden" id="fecha" name="fecha" value="<?php echo date('Y-m-d'); ?>">
        <input type="hidden" name="id_estado" value="<?php echo $id_estado; ?>">
        <input type="hidden" name="id_lote" value="<?php echo $id_lote; ?>">

        <div>
            <button class="submit-button"  href="acciones.php"  type="submit"><h3>Enviar</h3></button>
        </div>
    </form>
    <script>
        document.getElementById('submit-button').addEventListener('click', function(event) {
            var checkboxes = document.querySelectorAll('input[name="incidencia[]"]');
            var isChecked = false;
            for (var i = 0; i < checkboxes.length; i++) {
                if (checkboxes[i].checked) {
                    isChecked = true;
                    break;
                }
            }
            if (!isChecked) {
                // Si no hay ninguna casilla marcada, redirigir a acciones.php
                window.location.href = 'acciones.php';
                event.preventDefault(); // Evita que se envíe el formulario normalmente
            }
        });
    </script>
</body>
</html>