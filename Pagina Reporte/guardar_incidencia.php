<?php
session_start();
include 'conexion.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $latitud = $_POST['latitud'];
    $longitud = $_POST['longitud'];
    $provincia = $_POST['id_provincia'];   // ahora es texto libre
    $municipio = $_POST['municipio'];
    $barrio = $_POST['barrio'];
    $muertos = $_POST['muertos'] ?? 0;
    $heridos = $_POST['heridos'] ?? 0;
    $perdida_estimado = $_POST['perdida_estimado'] ?? 0;
    $link_redes = $_POST['link_redes'] ?? '';
    $id_usuario = $_SESSION['id_usuario'] ?? null;

    $sql = "INSERT INTO incidencias
        (fecha, titulo, descripcion, id_provincia, id_municipio, id_barrio, latitud, longitud,
        muertos, heridos, perdida_estimado, link_redes, id_usuario)
        VALUES (GETDATE(), ?, ?, NULL, NULL, NULL, ?, ?, ?, ?, ?, ?, ?)";

    $params = [$titulo, $descripcion, $latitud, $longitud, $muertos, $heridos, $perdida_estimado, $link_redes, $id_usuario];

    $stmt = sqlsrv_query($conn, $sql, $params);
    if($stmt){
        echo json_encode([
            "success"=>true,
            "incidencia"=>[
                "titulo"=>$titulo,
                "descripcion"=>$descripcion,
                "latitud"=>$latitud,
                "longitud"=>$longitud,
                "provincia"=>$provincia,
                "municipio"=>$municipio,
                "barrio"=>$barrio,
                "tipo"=>"No especificado",
                "fecha_ocurrencia"=>date("d/m/Y H:i")
            ]
        ]);
    }else{
        echo json_encode(["success"=>false,"message"=>"Error en la BD"]);
    }
}
