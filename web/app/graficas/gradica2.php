<?php
// Incluye los archivos necesarios para la conexión a la base de datos y la verificación de la sesión del usuario.

error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = getenv("DB_HOST") ?: "localhost";
$username = getenv("DB_USER") ?: "compost_user";
$password = "tecnocema.";
$database = "petiicones";

$conexion = new mysqli($servername, $username, $password, $database);

if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

// Inicializa variables para almacenar los IDs de los lotes y los datos para el gráfico.
$idsLote = [];
$datosGrafico = [];

try {
    // Establece la conexión con la base de datos usando PDO y configura el modo de error para lanzar excepciones.
    $conexion = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Realiza una consulta para obtener todos los IDs de los lotes.
    $consultaLote = "SELECT id_lote FROM lote";
    $stmtLote = $conexion->prepare($consultaLote);
    $stmtLote->execute();
    $idsLote = $stmtLote->fetchAll(PDO::FETCH_ASSOC);

    // Comprueba si se ha enviado un ID de lote específico mediante GET y lo almacena.
    $idLoteSeleccionado = isset($_GET['id_lote']) ? $_GET['id_lote'] : null;

    // Prepara la consulta SQL para obtener promedios de temperaturas y conteo de acciones específicas por fecha.
    $sql = "SELECT 
    DATE(e.fecha_estado) AS fecha, 
    AVG(e.temperatura_izquierda) AS temperatura_izquierda,

    (SELECT COUNT(*) 
     FROM accion_lote AS al 
     WHERE al.nombre_accion != 'Regar' 
     AND al.id_lote = e.id_lote 
     AND al.id_estado = e.id_estado) AS acciones
FROM estado AS e
JOIN accion_lote AS al ON e.id_estado = al.id_estado
WHERE al.nombre_accion = 'Regar'";

    // Añade un filtro a la consulta si se ha seleccionado un lote específico.
    if ($idLoteSeleccionado) {
        $sql .= " AND al.id_lote = :idLote";
    }

    // Completa la consulta SQL con una agrupación y ordenación por fecha.
    $sql .= " GROUP BY DATE(e.fecha_estado), e.id_lote, e.id_estado 
              ORDER BY DATE(e.fecha_estado)";

    // Prepara y, si es necesario, vincula el parámetro de ID de lote a la consulta.
    $stmt = $conexion->prepare($sql);
    if ($idLoteSeleccionado) {
        $stmt->bindParam(':idLote', $idLoteSeleccionado, PDO::PARAM_INT);
    }

    // Ejecuta la consulta y almacena los resultados.
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Si hay resultados, los procesa para adaptarlos al formato requerido por el gráfico.
    if (!empty($resultados)) {
        $datosGrafico = array_map(function($fila) {
            return [
                'fecha' => $fila['fecha'],
                'temperatura_izquierda' => floatval($fila['temperatura_izquierda']),
                'temperatura_centro' => floatval($fila['temperatura_centro']),
                'temperatura_derecha' => floatval($fila['temperatura_derecha']),
                'temperatura_externa' => floatval($fila['temperatura_externa']),
                'acciones_realizadas' => intval($fila['acciones']), 
            ];
        }, $resultados);
    }

    // Codifica los datos del gráfico a formato JSON para su uso en el cliente (JavaScript).
    $datosJson = json_encode($datosGrafico);
} catch (PDOException $e) {
    // Maneja posibles errores de conexión a la base de datos.
    die("No se pudo conectar a la base de datos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gráfico de Temperatura</title>
    <!-- Enlaza los estilos CSS y las bibliotecas necesarias para los gráficos y la funcionalidad de PDF. -->
    <link rel="stylesheet" href="../estilos.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.4/jspdf.debug.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation"></script>
</head>
<body>
<header>
    <!-- Muestra logos y provee navegación a través de imágenes y enlaces. -->
    <img src="../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
    <img src="../imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
</header>
<div class="botones">
    <!-- Provee botones para regresar a opciones principales o cerrar sesión. -->
    <a href="../opciones.php" class="botonatras"> 
        <img src="../imagenes/casita.png" alt="volver al inicio" width="20" height="20">
    </a>
    <a href="../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
</div>

<!-- Formulario para seleccionar un lote y recargar la página con el lote seleccionado. -->
<form action="" method="get">
    <label for="id_lote">Seleccione el lote:</label>
    <select name="id_lote" id="id_lote" onchange="this.form.submit()">
        <option value="">Todos los lotes</option>
        <?php
        // Itera sobre los lotes obtenidos de la base de datos para mostrarlos como opciones.
        foreach ($idsLote as $lote): ?>
            <option value="<?php echo $lote['id_lote']; ?>" 
                <?php echo $lote['id_lote'] == $idLoteSeleccionado ? 'selected' : ''; ?>>
                Lote <?php echo $lote['id_lote']; ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<!-- Botón para descargar el gráfico generado como PDF. -->
<button id="download-pdf">Descargar Gráfico</button>

<!-- Canvas donde se dibujará el gráfico de temperaturas y acciones. -->
<canvas id="myChart" width="800" height="400"></canvas>

<script>
// JavaScript para habilitar la descarga del gráfico como PDF.
document.getElementById('download-pdf').addEventListener('click', function() {
    html2canvas(document.getElementById('myChart'), { scale: 2 }).then(function(canvas) {
        const imgData = canvas.toDataURL('image/png');
        const pdf = new jsPDF({
            orientation: 'landscape',
            unit: 'pt',
            format: [canvas.width, canvas.height]
        });
        pdf.addImage(imgData, 'PNG', 0, 0, canvas.width, canvas.height);
        pdf.save('grafico-temperaturas.pdf');
    });
});
</script>
<script>
// JavaScript para generar y configurar el gráfico de Chart.js con los datos obtenidos.
const dataForChart = <?php echo $datosJson; ?>;
const ctx = document.getElementById('myChart').getContext('2d');
const chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: dataForChart.map(d => d.fecha),
        datasets: [{
            label: 'Temperatura Izquierda (cada punto es un riego)',
            data: dataForChart.map(d => d.temperatura_izquierda),
            borderColor: 'rgb(255, 99, 132)',
            fill: false,
        }, {
            label: 'Temperatura Centro (cada punto es un riego)',
            data: dataForChart.map(d => d.temperatura_centro),
            borderColor: 'rgb(54, 162, 235)',
            fill: false,
        }, {
            label: 'Temperatura Derecha (cada punto es un riego)',
            data: dataForChart.map(d => d.temperatura_derecha),
            borderColor: 'rgb(75, 192, 192)',
            fill: false,
        }, {
            label: 'Temperatura Externa (cada punto es un riego)',
            data: dataForChart.map(d => d.temperatura_externa),
            borderColor: 'rgb(153, 102, 255)',
            fill: false,
        }, {
            label: 'Otras Acciones Realizadas',
            data: dataForChart.map(d => d.acciones_realizadas),
            borderColor: 'rgb(255, 206, 86)',
            fill: false,
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Temperatura (°C)'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Fecha'
                }
            }
        }
    }
});
</script>
</body>
</html>