<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

$consultar=$hsr->prepare("SELECT * FROM linea");
$consultar->execute();
$lineas=$consultar->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($lineas);

$consultar=null;
$hsr=null;
?>