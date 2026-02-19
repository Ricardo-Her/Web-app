<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

$consultar=$hsr->prepare("SELECT * FROM proyecto");
$consultar->execute();
$proyectos=$consultar->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($proyectos);

$consultar=null;
$hsr=null;
?>