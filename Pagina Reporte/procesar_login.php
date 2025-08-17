<?php
session_start();

// Simulación de usuarios (después conectaremos con BD)
$usuario_valido = "demo";
$clave_valida = "1234";

// Capturamos los datos del formulario
$usuario = $_POST['usuario'] ?? '';
$clave = $_POST['clave'] ?? '';

// Validamos
if ($usuario === $usuario_valido && $clave === $clave_valida) {
    // Login correcto
    $_SESSION['usuario'] = $usuario;
    header("Location: dashboard.php");
    exit();
} else {
    // Error en login
    $_SESSION['mensaje'] = "Usuario o contraseña incorrectos";
    header("Location: login.php");
    exit();
}
