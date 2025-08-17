<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

include 'conexion.php';

// Traer incidencias existentes
$sql = "
SELECT i.id,
       i.titulo,
       ti.nombre AS tipo,
       i.descripcion,
       i.latitud,
       i.longitud,
       i.fecha AS fecha_ocurrencia,
       i.link_redes,
       i.muertos,
       i.heridos,
       i.perdida_estimado,
       u.nombre AS usuario,
       i.id_provincia AS provincia_text,
       i.id_municipio AS municipio_text,
       i.id_barrio AS barrio_text
FROM incidencias i
LEFT JOIN incidencia_tipo it ON i.id = it.id_incidencia
LEFT JOIN tipos_incidencia ti ON it.id_tipo = ti.id
LEFT JOIN usuarios u ON i.id_usuario = u.id
";

$stmt = sqlsrv_query($conn, $sql);
$incidencias = [];

if($stmt !== false){
    while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
        if(isset($row['fecha_ocurrencia']) && $row['fecha_ocurrencia'] instanceof DateTime){
            $row['fecha_ocurrencia'] = $row['fecha_ocurrencia']->format('d/m/Y H:i');
        }
        $incidencias[] = [
            "titulo"=>$row['titulo'],
            "descripcion"=>$row['descripcion'],
            "latitud"=>$row['latitud'],
            "longitud"=>$row['longitud'],
            "provincia"=>$row['provincia_text'] ?? "No especificado",
            "municipio"=>$row['municipio_text'] ?? "No especificado",
            "barrio"=>$row['barrio_text'] ?? "No especificado",
            "tipo"=>$row['tipo'] ?? "No especificado",
            "fecha_ocurrencia"=>$row['fecha_ocurrencia']
        ];
    }
}

$incidencias_json = json_encode($incidencias, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mapa de Incidencias</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<style>
body { font-family:'Segoe UI', Arial,sans-serif; margin:0; background:#f4f6f9; }
header { background:#1e3c72; color:white; padding:15px; text-align:center; font-size:20px; font-weight:bold; box-shadow:0 2px 5px rgba(0,0,0,0.2);}
#map { height:90vh; width:100%; }
a { color:white; text-decoration:none; }
a:hover { text-decoration:underline; }
.popup-card { font-size:14px; line-height:1.4em; }
.popup-card h3 { margin:0 0 5px 0; font-size:16px; color:#b30000; }
.popup-card p { margin:2px 0; }
.popup-label { font-weight:bold; color:#333; }
#btnNuevaIncidencia {
    position:absolute; top:20px; right:20px; z-index:1500;
    background:linear-gradient(90deg,#1e3c72,#2a5298);
    color:white; padding:12px 20px; border:none; border-radius:8px; cursor:pointer;
    font-weight:bold; font-size:14px; box-shadow:0 3px 6px rgba(0,0,0,0.3);
}
#btnNuevaIncidencia:hover { transform:scale(1.05); background:linear-gradient(90deg,#2a5298,#1e3c72); }
#modalIncidencia {
    display:none; position:fixed; top:0; left:0; width:100%; height:100%;
    background: rgba(0,0,0,0.6); justify-content:center; align-items:center; z-index:2000;
}
#modalIncidencia .contenido {
    background:white; padding:25px; border-radius:12px; width:420px; position:relative;
}
#modalIncidencia h2 { margin-top:0; font-size:18px; color:#1e3c72; text-align:center; }
#modalIncidencia input, #modalIncidencia textarea { width:100%; margin:8px 0; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px; }
#modalIncidencia button[type="submit"] {
    background:#1e3c72; color:white; border:none; padding:12px; border-radius:8px; font-weight:bold; cursor:pointer; width:100%; margin-top:10px;
}
#cerrarModal { position:absolute; top:10px; right:10px; cursor:pointer; background:#e74c3c; color:white; border:none; border-radius:50%; width:28px; height:28px; font-weight:bold; }
</style>
</head>
<body>

<header>
<h1>Mapa de Incidencias</h1>
<p>Bienvenido, <?= $_SESSION['usuario']; ?> | <a href="cerrar.php">Cerrar sesión</a></p>
</header>

<div id="map"></div>
<button id="btnNuevaIncidencia">Registrar Nueva Incidencia</button>

<!-- Modal -->
<div id="modalIncidencia">
<div class="contenido">
<button id="cerrarModal">X</button>
<h2>Registrar Incidencia</h2>
<form id="formIncidencia">
<input type="text" name="titulo" placeholder="Título" required>
<textarea name="descripcion" placeholder="Descripción" required></textarea>
<input type="number" step="any" name="latitud" placeholder="Latitud" required>
<input type="number" step="any" name="longitud" placeholder="Longitud" required>
<input type="text" name="id_provincia" placeholder="Provincia" required>
<input type="text" name="municipio" placeholder="Municipio" required>
<input type="text" name="barrio" placeholder="Barrio">
<input type="number" name="muertos" placeholder="Muertos" value="0">
<input type="number" name="heridos" placeholder="Heridos" value="0">
<input type="number" step="0.01" name="perdida_estimado" placeholder="Pérdida estimada" value="0">
<input type="text" name="link_redes" placeholder="Link redes sociales">
<button type="submit">Guardar Incidencia</button>
</form>
</div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var map = L.map('map').setView([18.7357, -70.1627], 7);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution:'&copy; OpenStreetMap contributors' }).addTo(map);

var incidencias = <?= $incidencias_json ?>;

function agregarMarcador(inc){
    let popup = `<div class="popup-card">
    <h3>${inc.titulo}</h3>
    <p><span class="popup-label">Tipo:</span> ${inc.tipo}</p>
    <p><span class="popup-label">Descripción:</span> ${inc.descripcion}</p>
    <p><span class="popup-label">Provincia:</span> ${inc.provincia}</p>
    <p><span class="popup-label">Municipio:</span> ${inc.municipio}</p>
    <p><span class="popup-label">Barrio:</span> ${inc.barrio}</p>
    <p><span class="popup-label">Fecha:</span> ${inc.fecha_ocurrencia}</p>
    </div>`;
    L.marker([parseFloat(inc.latitud), parseFloat(inc.longitud)]).addTo(map).bindPopup(popup);
}

// Cargar incidencias iniciales
incidencias.forEach(agregarMarcador);

// Abrir / Cerrar modal
document.getElementById("btnNuevaIncidencia").onclick = ()=>{ document.getElementById("modalIncidencia").style.display="flex"; }
document.getElementById("cerrarModal").onclick = ()=>{ document.getElementById("modalIncidencia").style.display="none"; }
window.onclick = e => { if(e.target.id=="modalIncidencia") e.target.style.display="none"; }

// Guardar incidencia en tiempo real
document.getElementById("formIncidencia").onsubmit = function(e){
    e.preventDefault();
    let formData = new FormData(this);
    fetch("guardar_incidencia.php", { method:"POST", body:formData })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            agregarMarcador(data.incidencia);
            alert("Incidencia guardada ✅");
            document.getElementById("modalIncidencia").style.display="none";
            this.reset();
        }else{
            alert("Error: " + data.message);
        }
    })
    .catch(err => console.error(err));
};
</script>
</body>
</html>
