<?php
$host = "localhost";
$db   = "sorteoprimeraedicion";
$user = "root";
$pass = "";

try {
    // Conexión estilo PDO (Para obtener_boletos.php)
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Conexión estilo MySQLi (Para apartar.php)
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");

    if ($conn->connect_error) {
        throw new Exception("Error MySQLi: " . $conn->connect_error);
    }
} catch(Exception $e) {
    header('Content-Type: application/json');
    die(json_encode(['status' => 'error', 'message' => $e->getMessage()]));
}
?>