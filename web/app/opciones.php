<?php
include("verificar_sesion.php");
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header>
        <img src="imagenes/logo.png" alt="logo comarca bajo aragon " id="logocomarca">
        <img src="imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
    </header>
    <div class="botones">
        <a href="opciones.php" onclick="history.go()" class="botonatras"> <img src="imagenes/casita.png" alt="ir a la pagina anterior" width="20" height="20"></a>
        <a href="cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
    </div>
    <main>
        <form method="post" onsubmit="redirigir(); return false;">
            <!-- Mostrar las imágenes según el rol del usuario -->
            <?php if ($_SESSION['rol_tipo_rol'] === 'admin'): ?>
                <div class="opciones-fila">
            <!-- Opción para introducir datos -->
            <div class="opciones-imagen-con-texto">
                <a href="introducirdatos/busqueda.php"><img src="imagenes/introducir_datos.jpeg" alt="boton_introducir" class="imagenes-administracion"></a>
                <div class="opciones-texto-sobre-imagen">Introducir Datos</div>
            </div>
            <!-- Opción para ver datos -->
            <div class="opciones-imagen-con-texto">
                <a href="verdatos/ver_datos.php"><img src="imagenes/ver_datos.jpeg" alt="boton_ver" class="imagenes-administracion"></a>
                <div class="opciones-texto-sobre-imagen">Ver Datos</div>
            </div>
        </div>
        <div class="opciones-fila">
            <!-- Opción para ver gráficas -->
            <div class="opciones-imagen-con-texto">
                <a href="graficas/grafica-temperatura.php"><img src="imagenes/graficas.jpeg" alt="boton_grafica" class="imagenes-administracion"></a>
                <div class="opciones-texto-sobre-imagen">Ver Gráficas</div>
            </div>
            <!-- Opción para administración -->
            <div class="opciones-imagen-con-texto"> 
                <a href="administracion/administracion.php"><img src="imagenes/administrar.jpeg" alt="boton_administracion" class="imagenes-administracion"></a>
                <div class="opciones-texto-sobre-imagen">Página Administración</div>
            </div>
        </div>
            <?php elseif ($_SESSION['rol_tipo_rol'] === 'lectura'): ?>
                <div class="opciones-fila">
    <!-- Opción para ver datos -->
    <div class="opciones-imagen-con-texto">
        <a href="verdatos/ver_datos.php"><img src="imagenes/ver_datos.jpeg" alt="boton_ver" class="imagenes-administracion"></a>
        <div class="opciones-texto-sobre-imagen">Ver Datos</div>
    </div>

    <!-- Opción para ver gráficas -->
    <div class="opciones-imagen-con-texto">
        <a href="graficas/grafica-temperatura.php"><img src="imagenes/graficas.jpeg" alt="boton_grafica" class="imagenes-administracion"></a>
        <div class="opciones-texto-sobre-imagen">Ver Gráficas</div>
    </div>
</div>
            <?php elseif ($_SESSION['rol_tipo_rol'] === 'maestro compostero'): ?>
                <div class="opciones-fila">
    <!-- Opción para introducir datos -->
    <div class="opciones-imagen-con-texto">
        <a href="introducirdatos/busqueda.php"><img src="imagenes/introducir_datos.jpeg" alt="boton_introducir" class="imagenes-administracion"></a>
        <div class="opciones-texto-sobre-imagen">Introducir Datos</div>
    </div>
    <!-- Opción para ver datos -->
    <div class="opciones-imagen-con-texto">
        <a href="verdatos/ver_datos.php"><img src="imagenes/ver_datos.jpeg" alt="boton_ver" class="imagenes-administracion"></a>
        <div class="opciones-texto-sobre-imagen">Ver Datos</div>
    </div>
    <!-- Opción para ver gráficas -->
    <div class="opciones-imagen-con-texto">
        <a href="graficas/grafica-temperatura.php"><img src="imagenes/graficas.jpeg" alt="boton_grafica" class="imagenes-administracion"></a>
        <div class="opciones-texto-sobre-imagen">Ver Gráficas</div>
    </div>
</div>

            <?php endif; ?>
        </form>
        </main>
    <!-- Botón para ver el mapa -->
    <div style="text-align: center; margin-top: 20px;">
        <a href="ubicacion.html" class="boton-ver-mapa">Ver Mapa</a>
    </div>
</body>
</html>
