<?php
include 'conectar.php';
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['boletos']) && is_array($data['boletos'])) {
    try {
        // Preparamos la lista para el SQL: '1','2','3'
        $ids = implode(',', array_map('intval', $data['boletos']));

        $sql = "UPDATE boletos SET 
                estado = 'disponible', 
                nombre_cliente = NULL, 
                telefono = NULL, 
                fecha_reserva = NULL 
                WHERE numero_boleto IN ($ids)";
        
        $pdo->exec($sql);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>