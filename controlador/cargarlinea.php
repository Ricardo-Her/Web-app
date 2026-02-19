<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

$consultar=$hsr->prepare("SELECT * FROM linea WHERE linea_id=:id");
$consultar->bindParam(':id',$_POST['id']);
$consultar->execute();
$linea=$consultar->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($linea[0]);

$consultar=null;
$hsr=null;
?>