<?php
include 'conexion.php'; // Tu archivo de conexión a la DB

// Recibir datos JSON
$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $precio = $data['precio'];
    $premio = $data['premio'];
    $whatsapp = $data['whatsapp'];

    $sql = "UPDATE configuracion SET 
            precio_boleto = ?, 
            premio_detalle = ?, 
            whatsapp_contacto = ? 
            WHERE id = 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("dss", $precio, $premio, $whatsapp);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
}
?>