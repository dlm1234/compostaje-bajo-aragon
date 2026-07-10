<?php
// Parámetros de conexión
include("../conexion.php");
include("../verificar_sesion.php");
include("../permiso_rol_lectura.php");

// Obtener los datos del formulario
$id_estado = $_POST['id_estado'];
$id_lote = $_POST['id_lote'];
$compost = $_POST['compost'];
$residuo = $_POST['residuo'];
$malla = $_POST['malla'];

// Fecha
$fecha = $_POST['fecha'];
// Convierte la cadena en un timestamp
$timestamp = strtotime($fecha);
// Formatea el timestamp como una fecha en formato 'Y-m-d' (año-mes-día)
$fecha_formateada = date('Y-m-d', $timestamp);

// Procesar el formulario si se envió
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar si se seleccionaron acciones
    if(isset($_POST['accion']) && !empty($_POST['accion'])) {
        // Iterar sobre las acciones seleccionadas
        foreach($_POST['accion'] as $nombre_accion) {
            // Insertar la acción en la tabla accion_lote
            $query = "INSERT INTO accion_lote (id_lote, nombre_accion, id_estado) VALUES ('$id_lote', '$nombre_accion', '$id_estado')";
            if(mysqli_query($conexion, $query)) {
                // Accion Trasvasar
                if ($nombre_accion === 'Trasvasar') {
                    // Obtener el módulo actual del lote
                    $query_modulo_actual = "SELECT nombre_modulo , nombre_fila, codigo_area, codigo_localidad FROM composicion_modulo WHERE id_lote = $id_lote";
                    $resultado_modulo_actual = mysqli_query($conexion, $query_modulo_actual);
                    $fila_modulo_actual = mysqli_fetch_assoc($resultado_modulo_actual);
                    $modulo_actual = $fila_modulo_actual['nombre_modulo'];
                    $fila_actual = $fila_modulo_actual['nombre_fila'];
                    $codigo_area = $fila_modulo_actual['codigo_area'];
                    $codigo_localidad = $fila_modulo_actual['codigo_localidad'];

                    if ($fila_modulo_actual){
                        // Verificar las condiciones y realizar el trasvasado
                        if ($modulo_actual == 1) {
                            // Trasvasar al módulo 2
                            $id_modulo_origen = 1;
                            $id_modulo_destino = 2;
                        } elseif ($modulo_actual == 2) {
                            // Trasvasar al módulo 3
                            $id_modulo_origen = 2;
                            $id_modulo_destino = 3;
                        } elseif ($modulo_actual == 3) {
                            // No se puede trasvasar, mostrar mensaje
                            echo "No se puede trasvasar porque el lote ya está en el módulo 3.";
                            continue; // Saltar a la siguiente iteración del bucle
                        }
                    }

                    // Dejar nulo el modulo origen
                    $query_trasvasar = "UPDATE composicion_modulo SET id_lote = NULL WHERE nombre_modulo = $id_modulo_origen AND nombre_fila = '$fila_actual' AND codigo_area = '$codigo_area' AND codigo_localidad = '$codigo_localidad'";
                    if(mysqli_query($conexion, $query_trasvasar)) {

                    } else {
                        echo "Error al trasvasar el lote: " . mysqli_error($conexion) . "<br>";
                    }

                    // Realizar el trasvasado
                    $query_update_null = "UPDATE composicion_modulo SET id_lote = $id_lote WHERE nombre_modulo = $id_modulo_destino AND nombre_fila = '$fila_actual' AND codigo_area = '$codigo_area' AND codigo_localidad = '$codigo_localidad'";
                    if(mysqli_query($conexion, $query_update_null)){
                        header ("Location: busqueda.php");
                    } else {
                        echo "Error al dejar el código nulo";
                    }
                }
                //Accion Cosechar
                if ($nombre_accion === 'Cosechar') {
                   // Obtener el módulo actual del lote
                   $query_modulo_actual = "SELECT nombre_modulo , nombre_fila, codigo_area, codigo_localidad FROM composicion_modulo WHERE id_lote = $id_lote";
                   $resultado_modulo_actual = mysqli_query($conexion, $query_modulo_actual);
                   $fila_modulo_actual = mysqli_fetch_assoc($resultado_modulo_actual);
                   $modulo_actual = $fila_modulo_actual['nombre_modulo'];
                   $fila_actual = $fila_modulo_actual['nombre_fila'];
                   $codigo_area = $fila_modulo_actual['codigo_area'];
                   $codigo_localidad = $fila_modulo_actual['codigo_localidad'];

                   if ($fila_modulo_actual){
                       // Verificar las condiciones y realizar el trasvasado
                       if ($modulo_actual == 1) {
                           // No se puede cosechar
                           echo "No se puede cosechar en el modulo en el modulo 1";
                       } elseif ($modulo_actual == 2) {
                           // No 
                           echo "No se puede cosechar en el modulo en el modulo 2";
                       } elseif ($modulo_actual == 3) {
                           // Cerrar lote - cosecha
                           $query_cosechar = "UPDATE lote SET `fecha_cierre` = '$fecha_formateada', `compost` = '$compost', `residuo` = '$residuo', `malla` = '$malla' WHERE id_lote = '$id_lote'";
                           if(mysqli_query($conexion, $query_cosechar)) {
                                $query_cosechar_nulo = "UPDATE composicion_modulo SET id_lote = NULL WHERE nombre_modulo = '$modulo_actual' AND nombre_fila = '$fila_actual' AND codigo_area = '$codigo_area' AND codigo_localidad = '$codigo_localidad'";
                                if(mysqli_query($conexion, $query_cosechar_nulo)) {
                                }
                           } else{

                           }
                       }
                   } 
                }
            } else {
                echo "Error al insertar la acción '$nombre_accion': " . mysqli_error($conexion) . "<br>";
            }
        }
    }
}
header("Location: busqueda.php");
?>