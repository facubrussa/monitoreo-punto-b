<?php
// Conexión a la base de datos estaciones
$conn = new mysqli("127.0.0.1", "root", "", "estaciones");
if ($conn->connect_error) { die("Error: " . $conn->connect_error); }

// Consultas para los datos
$sql_tabla = "SELECT m.fecha, m.hora, e.nombre as estacion, s.nombre as sensor, m.valor 
              FROM medicion m
              JOIN estacion_sensor es ON m.esstacion_sensor_id = es.id
              JOIN estaciones e ON es.estacion_id = e.id_estacion
              JOIN sensores s ON es.sensor_id = s.id
              ORDER BY m.fecha DESC LIMIT 6";

$sql_grafico = "SELECT e.nombre, COUNT(es.sensor_id) as total 
                FROM estaciones e 
                JOIN estacion_sensor es ON e.id_estacion = es.estacion_id 
                GROUP BY e.nombre";

$res_tabla = $conn->query($sql_tabla);
$res_grafico = $conn->query($sql_grafico);

$nombres_est = []; $totales_sen = [];
while($row = $res_grafico->fetch_assoc()) {
    $nombres_est[] = $row['nombre'];
    $totales_sen[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PuntoB | Monitoreo Activo</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --mp-blue: #009EE3;
            --mp-dark-blue: #143E8C;
            --mp-light-blue: #E1F5FE;
            --mp-bg: #EBEBEB;
            --white: #FFFFFF;
            --text: #333333;
            --text-light: #999999;
        }

        body { 
            font-family: 'Montserrat', sans-serif; 
            background-color: var(--mp-bg); 
            margin: 0; 
            padding: 0;
            color: var(--text);
        }

        /* Header estilo Mercado Pago */
        header {
            background-color: var(--mp-blue);
            padding: 15px 20px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .brand {
            font-weight: 700;
            font-size: 22px;
            color: var(--white);
            letter-spacing: -0.5px;
        }

        .brand span { font-weight: 400; }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .welcome-msg {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 25px;
        }

        /* Tarjetas Redondeadas */
        .card {
            background: var(--white);
            border-radius: 20px; /* Bordes muy redondeados */
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: none;
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text);
        }

        /* Tabla Estilizada */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            font-size: 13px;
            color: var(--text-light);
            font-weight: 600;
            padding: 10px;
            border-bottom: 1px solid #EEE;
        }

        td {
            padding: 15px 10px;
            font-size: 15px;
            border-bottom: 1px solid #F5F5F5;
        }

        .status-pill {
            background-color: var(--mp-light-blue);
            color: var(--mp-blue);
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
        }

        .val-text {
            font-weight: 700;
            color: var(--mp-dark-blue);
        }

        /* Gráfico */
        .chart-container {
            height: 300px;
            position: relative;
        }

        @media (max-width: 768px) {
            .container { padding: 10px; }
        }
    </style>
</head>
<body>

<header>
    <div class="brand">Punto<span>B</span></div>
</header>

<div class="container">
    <div class="welcome-msg">Hola, Facundo 👋</div>

    <div class="card">
        <div class="card-title">Distribución por Estación</div>
        <div class="chart-container">
            <canvas id="mpChart"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Actividad reciente</div>
        <table>
            <thead>
                <tr>
                    <th>Estación</th>
                    <th>Sensor</th>
                    <th>Medición</th>
                    <th>Hora</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $res_tabla->fetch_assoc()): ?>
                <tr>
                    <td><span class="status-pill"><?php echo $row['estacion']; ?></span></td>
                    <td style="font-weight: 600;"><?php echo $row['sensor']; ?></td>
                    <td class="val-text"><?php echo number_format($row['valor'], 1); ?> units</td>
                    <td style="color: var(--text-light);"><?php echo $row['hora']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const ctx = document.getElementById('mpChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($nombres_est); ?>,
        datasets: [{
            label: 'Sensores',
            data: <?php echo json_encode($totales_sen); ?>,
            backgroundColor: '#009EE3',
            borderRadius: 10, // Barras redondeadas
            barThickness: 40
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { grid: { display: false }, border: { display: false } },
            x: { grid: { display: false }, border: { display: false } }
        }
    }
});
</script>

</body>
</html>