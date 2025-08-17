<?php
/** @return resource|false */
function sqlsrv_connect(string $serverName, array $connectionInfo) {}
/** @return resource|false */
function sqlsrv_query($conn, string $query, array $params = [], array $options = []) {}
/** @return array|false */
function sqlsrv_fetch_array($stmt, int $fetchType = SQLSRV_FETCH_ASSOC) {}
/** @return bool */
function sqlsrv_close($conn) {}
/** @return array */
function sqlsrv_errors() {}


if (!defined('SQLSRV_FETCH_ASSOC')) {
    define('SQLSRV_FETCH_ASSOC', 2); // valor real de la constante
}

if (!function_exists('sqlsrv_execute')) {
    function sqlsrv_execute($stmt) {
        // Simula siempre éxito (o false para simular error)
        return true;
    }
}


if (!function_exists('sqlsrv_prepare')) {
    function sqlsrv_prepare($conn, string $query, array $params = []) {
        // Puedes retornar un valor "falso" o un arreglo dummy
        return false; // o return null;
    }
}