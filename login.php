<?php
session_start();

// CONFIGURACIÓN: Cambia '1234' por el código que tú quieras
$codigo_secreto = "RifAGueRRero1209"; 
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo_ingresado = $_POST['codigo'] ?? '';

    if ($codigo_ingresado === $codigo_secreto) {
        // Creamos la llave de acceso
        $_SESSION['admin_auth'] = "AUTORIZADO";
        header("Location: admin.php");
        exit();
    } else {
        $error = "Código incorrecto. Intenta de nuevo.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso Administrativo</title>
    <style>
        body { background: #121212; color: white; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: #1e1e1e; padding: 40px; border-radius: 15px; border-top: 5px solid #f1c40f; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.5); width: 320px; }
        input { width: 100%; padding: 12px; margin: 15px 0; border-radius: 8px; border: 1px solid #444; background: #2a2a2a; color: white; text-align: center; font-size: 1.2rem; box-sizing: border-box; }
        button { background: #f1c40f; color: black; border: none; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; width: 100%; transition: 0.3s; }
        .error { color: #e74c3c; font-size: 0.9rem; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Sorteos Guerrero</h2>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
        <form method="POST" action="login.php">
            <input type="password" name="codigo" placeholder="Introduce el código" autofocus required>
            <button type="submit">Entrar al Panel</button>
        </form>
    </div>
</body>
</html>