<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

$consultar=$hsr->prepare("SELECT * FROM proyecto WHERE proyecto_id=:id");
$consultar->bindParam(':id',$_POST['id']);
$consultar->execute();
$proyecto=$consultar->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($proyecto[0]);

$consultar=null;
$hsr=null;
?>