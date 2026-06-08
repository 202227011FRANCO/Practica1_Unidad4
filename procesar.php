<?php

session_start();

$nombre = $_POST['nombre'];
$departamento = $_POST['departamento'];
$categoria = $_POST['categoria'];
$descripcion = $_POST['descripcion'];

if(empty(trim($descripcion))){
    die("Error: Debes describir el problema.");
}

$ticket = rand(1000,9999);

$_SESSION['ticket_actual'] = [
    'ticket' => $ticket,
    'nombre' => $nombre,
    'departamento' => $departamento,
    'categoria' => $categoria
];

header("Location: comprobante.php");
exit();

?>