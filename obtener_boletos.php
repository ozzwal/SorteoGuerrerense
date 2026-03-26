<?php
// Desactivar errores visibles para que no ensucien el JSON
error_reporting(0);
ini_set('display_errors', 0);

include 'conectar.php';

header('Content-Type: application/json');

try {
    // Usamos LPAD para que el número llegue siempre como '0001', '0125', etc.
    $stmt = $pdo->query("SELECT LPAD(numero_boleto, 4, '0') as numero_boleto, estado FROM boletos ORDER BY numero_boleto ASC");
    $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($resultado);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>