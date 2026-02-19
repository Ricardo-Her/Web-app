<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

$editar=$hsr->prepare("UPDATE linea SET titulo=:tit, descripcion=:des WHERE linea_id=:id");
$editar->bindParam(':tit',$_POST['titulo']);
$editar->bindParam(':des',$_POST['descripcion']);
$editar->bindParam(':id',$_POST['id']);

if($editar->execute()){
	echo "información de la línea actualizada.";
	$editar=null;
	$hsr=null;
} else {
	echo "Ocurrio un error al actualizar la información de la línea seleccionada, intenta de nuevo más tarde";
}
?>