<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Conectar a la base de datos
include 'conexion.php';

$sql = "SELECT titulo, latitud, longitud, descripcion FROM incidencias";
$stmt = sqlsrv_query($conn, $sql);
$incidencias = [];

if ($stmt !== false) {
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $incidencias[] = $row;
    }
}

// Convertir a JSON para usar en JavaScript
$incidencias_json = json_encode($incidencias, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Mapa de Incidencias</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
        }
        header {
            background: #333;
            color: white;
            padding: 10px;
            text-align: center;
        }
        #map {
            height: 90vh;
            width: 100%;
        }
    </style>
</head>
<body>
    <header>
        <h1>Mapa de Incidencias</h1>
        <p>Bienvenido, <?php echo $_SESSION['usuario']; ?> | <a href="cerrar.php" style="color:white;">Cerrar sesión</a></p>
        <button onclick="window.location.href='incidencias.php'">Ver todas las incidencias</button>
    </header>

    <div id="map"></div>

    <script>
var incidencias = <?php echo $incidencias_json; ?>;

var map = L.map('map').setView([18.7357, -70.1627], 7);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

incidencias.forEach(function(inc) {
    if (inc.latitud && inc.longitud) {
        L.marker([parseFloat(inc.latitud), parseFloat(inc.longitud)])
         .addTo(map)
         .bindPopup("<b>" + inc.titulo + "</b><br>" + inc.descripcion);
    }
});
</script>


    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Crear el mapa y centrarlo en República Dominicana
        var map = L.map('map').setView([18.7357, -70.1627], 7);

        // Capa base (OpenStreetMap)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Ejemplo: marcador de incidencia
        L.marker([18.4861, -69.9312])
            .addTo(map)
            .bindPopup("<b>Incidencia:</b> Corte de energía<br><b>Ubicación:</b> Santo Domingo");

        L.marker([19.223, -70.528])
            .addTo(map)
            .bindPopup("<b>Incidencia:</b> Inundación<br><b>Ubicación:</b> La Vega");
    </script>
</body>
</html>

