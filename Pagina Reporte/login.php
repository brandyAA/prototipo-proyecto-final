<?php
// Si hay un mensaje de error lo mostramos
session_start();
$mensaje = "";
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 12px;
            width: 350px;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.3);
            text-align: center;
        }
        .login-container h2 {
            margin-bottom: 20px;
            color: #1e3c72;
        }
        .login-container input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        .login-container button {
            width: 100%;
            padding: 12px;
            background-color: #1e3c72;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        .login-container button:hover {
            background-color: #2a5298;
        }
        .login-container a {
            display: block;
            margin-top: 10px;
            font-size: 14px;
            text-decoration: none;
            color: #1e3c72;
        }
        .login-container a:hover {
            text-decoration: underline;
        }
        .mensaje-error {
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje-error"><?= $mensaje ?></div>
        <?php endif; ?>
        <form action="procesar_login.php" method="POST">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="clave" placeholder="Contraseña" required>
            <button type="submit">Entrar</button>
            <a href="registro.php">¿No tienes cuenta? Regístrate</a>
        </form>
    </div>

</body>
</html>
