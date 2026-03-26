<?php
include "conectar.php";

$id = $_GET['id'];
$estado = $_GET['estado'];

$conn->query("UPDATE boletos SET estado='$estado' WHERE id=$id");

header("Location: admin.php");
?>