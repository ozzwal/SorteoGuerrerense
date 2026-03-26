<?php
require_once 'conectar.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Volvemos el estado a 'disponible' y limpiamos los datos del cliente
    $sql = "UPDATE boletos SET 
            estado = 'disponible', 
            nombre_cliente = NULL, 
            telefono = NULL, 
            estado_mexico = NULL, 
            fecha_compra = NULL 
            WHERE id = $id";

    if ($conn->query($sql)) {
        header("Location: admin.php?msg=liberado");
    } else {
        echo "Error al liberar: " . $conn->error;
    }
}
?>