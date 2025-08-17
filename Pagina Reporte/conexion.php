<?php
$serverName = "DESKTOP-KG2TPPK"; // Tu nombre del servidor SQL
$connectionOptions = [
    "Database" => "reporte_incidencias",
    "Uid" => "usuario_php",
    "PWD" => "12345",
    "CharacterSet" => "UTF-8"
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>