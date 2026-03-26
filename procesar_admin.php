<?php
include 'conectar.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'liberar_todo') {
    try {
        // Esta consulta pone el estado en disponible y limpia los datos del cliente
        // Si una columna no existe, el error saltará aquí.
        $sql = "UPDATE boletos SET 
                estado = 'disponible', 
                nombre_cliente = NULL, 
                telefono_cliente = NULL, 
                fecha_reserva = NULL";
        
        $pdo->prepare($sql)->execute();

        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        // Esto te dirá exactamente qué columna está fallando si el error persiste
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}
if ($_POST['accion'] === 'liberar_multiples') {
    $ids = explode(',', $_POST['ids']);

    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $sql = "UPDATE boletos 
            SET estado='disponible', nombre_cliente=NULL, telefono=NULL, fecha_reserva=NULL 
            WHERE numero_boleto IN ($placeholders)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($ids);

    echo json_encode(['success' => true]);
    exit;
}