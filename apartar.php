<?php
// Bloqueamos cualquier salida de texto que no sea JSON para evitar errores de red
error_reporting(0); 
header('Content-Type: application/json');
require_once 'conectar.php';
try {
    require_once 'conectar.php';

    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (!$data || empty($data['numeros'])) {
        throw new Exception("Datos recibidos no válidos.");
    }

    $numeros = $data['numeros'];
    $nombre  = $conn->real_escape_string($data['nombre']);
    $tel     = $conn->real_escape_string($data['telefono']);
    $edo     = $conn->real_escape_string($data['estado_mexico']);
    $fecha   = date('Y-m-d'); // Formato para tu columna tipo 'date'

    // Usamos una Transacción: o se apartan todos o ninguno. Evita errores si se cae el internet a mitad.
    $conn->begin_transaction();

    foreach ($numeros as $num) {
        // Verificamos disponibilidad real antes de actualizar
        $res = $conn->query("SELECT estado FROM boletos WHERE numero_boleto = '$num' AND estado = 'disponible'");
        if ($res->num_rows === 0) {
            throw new Exception("El boleto $num ya no está disponible.");
        }

        // Actualizamos con los nombres exactos de tu tabla
        $sql = "UPDATE boletos SET 
                estado = 'vendido', 
                nombre_cliente = '$nombre', 
                telefono = '$tel', 
                estado_mexico = '$edo', 
                fecha_compra = '$fecha' 
                WHERE numero_boleto = '$num'";

        if (!$conn->query($sql)) {
            throw new Exception("Error al procesar el boleto $num.");
        }
    }

    $conn->commit();
    echo json_encode(['status' => 'success']);

} catch (Exception $e) {
    if (isset($conn)) $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>