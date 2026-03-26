<?php
include "conectar.php";

$numero = $_GET['numero'];

$result = $conn->query("SELECT * FROM boletos WHERE numero_boleto = '$numero'");

$boletos = [];

while($row = $result->fetch_assoc()){
    $boletos[] = $row;
}

echo json_encode($boletos);
?>