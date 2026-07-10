<?php
include("../conexion.php");
include("../verificar_sesion.php");

$datosGrafico = []; // Inicializa la variable aquí para asegurar que siempre está definida

try {
    $conexion = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $idLoteSeleccionado = isset($_GET['id_lote']) ? $_GET['id_lote'] : null;

    // Prepara la consulta SQL para obtener todas las acciones realizadas por fecha
    $consultaAcciones = "SELECT e.fecha_estado, a.nombre_accion, COUNT(al.id_lote) AS cantidad
                         FROM estado e
                         LEFT JOIN accion_lote al ON e.id_estado = al.id_estado
                         LEFT JOIN accion a ON a.nombre_accion = al.nombre_accion
                         WHERE :idLote IS NULL OR al.id_lote = :idLote
                         GROUP BY e.fecha_estado, a.nombre_accion
                         ORDER BY e.fecha_estado, a.nombre_accion";

    $stmtAcciones = $conexion->prepare($consultaAcciones);

    // Vincula el parámetro idLote si es que hay uno seleccionado
    $stmtAcciones->bindParam(':idLote', $idLoteSeleccionado);

    $stmtAcciones->execute();

    // Fetch all the results
    $resultadosAcciones = $stmtAcciones->fetchAll(PDO::FETCH_ASSOC);

    foreach ($resultadosAcciones as $accion) {
        $fecha = $accion['fecha_estado'];
        $nombreAccion = $accion['nombre_accion'];
        $cantidad = $accion['cantidad'];

        // Si la fecha no está en el array, añádela
        if (!isset($datosGrafico[$fecha])) {
            $datosGrafico[$fecha] = [];
        }

        // Añade el nombre de la acción y su cantidad a la fecha correspondiente
        $datosGrafico[$fecha][$nombreAccion] = $cantidad;
    }

    // Convierte los datos del gráfico a formato JSON
    $datosJson = json_encode($datosGrafico);

} catch (PDOException $e) {
    die("No se pudo conectar a la base de datos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gráfico de Acciones</title>
    <link rel="stylesheet" href="../estilos.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.4/jspdf.debug.js"></script>
</head>
<body>
<header>
    <img src="../imagenes/logo.png" alt="logo comarca bajo aragón" id="logocomarca">
    <img src="../imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
</header>
<div class="botones">
    <a href="../opciones.php" class="botonatras"> 
        <img src="../imagenes/casita.png" alt="volver al inicio" width="20" height="20">
    </a>
    <a href="../cerrar_sesion.php" class="botonusuario">Cerrar Sesión</a>
</div>

<form action="" method="get">
    <div id="lote-container">
        <label for="id_lote">Seleccione el lote:</label>
        <select name="id_lote" id="id_lote" onchange="this.form.submit()">
            <option value="">Todos los lotes</option>
            <?php foreach ($idsLote as $lote): ?>
                <option value="<?php echo $lote['id_lote']; ?>" <?php echo $lote['id_lote'] == $idLoteSeleccionado ? 'selected' : ''; ?>>
                    Lote <?php echo $lote['id_lote']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</form>

<button id="download-pdf">Descargar Gráfico</button>
<canvas id="myChart" width="800" height="400"></canvas>

<script>
document.getElementById('download-pdf').addEventListener('click', function() {
    html2canvas(document.getElementById('myChart')).then(function(canvas) {
        const imgData = canvas.toDataURL('image/png');
        const pdf = new jsPDF('landscape');
        pdf.addImage(imgData, 'PNG', 0, 0);
        pdf.save('grafico-acciones.pdf');
    });
});

const dataForChart = <?php echo $datosJson; ?>;
const ctx = document.getElementById('myChart').getContext('2d');

let datasets = [];
for (const accion in dataForChart[Object.keys(dataForChart)[0]]) {
    datasets.push({
        label: accion,
        data: Object.keys(dataForChart).map(fecha => dataForChart[fecha][accion] || 0),
        borderColor: getRandomColor(),
        fill: false,
    });
}

const myChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: Object.keys(dataForChart),
        datasets: datasets,
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
            },
        },
    },
});

function getRandomColor() {
    const letters = '0123456789ABCDEF';
    let color = '#';
    for (let i = 0; i < 6; i++) {
        color += letters[Math.floor(Math.random() * 16)];
    }
    return color;
}
</script>
</body>
</html>