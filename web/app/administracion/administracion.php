<?php
include("../conexion.php");
include("../verificar_sesion.php");
include("../permiso_rol_maestro.php");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administracion</title>
    <link rel="stylesheet" href="../estilos.css">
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

    <main >
        <div class="checkbox-container">
            <div class="checkbox-group">
                <input type="checkbox" id="checkbox1" class="checkbox1" name="checkbox1" onclick="redirectUsuario()">
                <label for="checkbox1" class="checkbox-custom">
                    <div class="checkbox-content">
                        <img src="../imagenes/administracion_usuario.jpeg" alt="Imagen 1">
                        <span class="checkbox-label">Usuario</span>
                    </div>
                </label>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="checkbox2" class="checkbox1" name="checkbox2" onclick="redirectLocalidad()">
                <label for="checkbox2" class="checkbox-custom">
                    <div class="checkbox-content">
                        <img src="../imagenes/administracion_localidades.jpeg" alt="Imagen1">
                        <span class="checkbox-label">Localidad</span>
                    </div>
                </label>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="checkbox3" class="checkbox1" name="checkbox3" onclick="redirectArea()">
                <label for="checkbox3" class="checkbox-custom">
                    <div class="checkbox-content">
                        <img src="../imagenes/administracion_area.jpeg" alt="Imagen 3">
                        <span class="checkbox-label">Área</span>
                    </div>
                </label>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="checkbox4" class="checkbox1" name="checkbox4" onclick="redirectFila()">
                <label for="checkbox4" class="checkbox-custom">
                    <div class="checkbox-content">
                        <img src="../imagenes/administracion_filas.jpeg" alt="Imagen 4">
                        <span class="checkbox-label">Fila</span>
                    </div>
                </label>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="checkbox5" class="checkbox1" name="checkbox5" onclick="redirectModulo()">
                <label for="checkbox5" class="checkbox-custom">
                    <div class="checkbox-content">
                        <img src="../imagenes/modulo.jpeg" alt="Imagen 5">
                        <span class="checkbox-label">Módulo</span>
                    </div>
                </label>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="checkbox6" class="checkbox1" name="checkbox6" onclick="redirectLote()">
                <label for="checkbox6" class="checkbox-custom">
                    <div class="checkbox-content">
                        <img src="../imagenes/lote.jpeg" alt="Imagen 6">
                        <span class="checkbox-label">Lote</span>
                    </div>
                </label>
            </div>
            <!-- Nuevas imágenes agregadas -->
            <div class="checkbox-group">
                <input type="checkbox" id="checkbox7" class="checkbox1" name="checkbox7" onclick="redirectIncidencias()">
                <label for="checkbox7" class="checkbox-custom">
                    <div class="checkbox-content">
                        <img src="../imagenes/impropio.jpeg" alt="Incidencia">
                        <span class="checkbox-label">Incidencia</span>
                    </div>
                </label>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="checkbox8" class="checkbox1" name="checkbox8" onclick="redirectAcciones()">
                <label for="checkbox8" class="checkbox-custom">
                    <div class="checkbox-content">
                        <img src="../imagenes/acciones.jpeg" alt="Acciones">
                        <span class="checkbox-label">Acciones</span>
                    </div>
                </label>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="checkbox9" class="checkbox1" name="checkbox9" onclick="redirectComposicionModulo()">
                <label for="checkbox9" class="checkbox-custom">
                    <div class="checkbox-content">
                        <img src="../imagenes/composicion_modulo.png" alt="Composicion Modulo">
                        <span class="checkbox-label">Composicion Modulo</span>
                    </div>
                </label>
            </div>
            <!-- Fin de las nuevas imágenes -->
        </div>
    </main>

    <script>
        function redirectUsuario() {
            window.location.href = "adm_usuario.php";
        }

        function redirectLocalidad() {
            window.location.href = "adm_localidad.php";
        }

        function redirectArea() {
            window.location.href = "adm_area.php"
        }

        function redirectFila() {
            window.location.href = "adm_fila.php"
        }

        function redirectModulo() {
            window.location.href = "adm_modulo.php"
        }

        function redirectLote() {
            window.location.href = "adm_lote.php"
        }

        // Nuevas funciones de redirección
        function redirectIncidencias() {
            window.location.href = "adm_incidencia.php";
        }

        function redirectAcciones() {
            window.location.href = "adm_accion.php";
        }
        function redirectComposicionModulo() {
            window.location.href = "adm_composicion_modulo.php";
        }
    </script>
</body>
</html>