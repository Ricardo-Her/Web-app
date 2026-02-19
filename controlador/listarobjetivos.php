<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

$consultar=$hsr->prepare("SELECT * FROM Objetivos");
$consultar->execute();
$arreglo=$consultar->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($arreglo);

$consultar=null;
$hsr=null;
?>