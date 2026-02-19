<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

$editar=$hsr->prepare("UPDATE enlace SET titulo=:tit, url=:url, descripcion=:des WHERE enlace_id=:id");
$editar->bindParam(':tit',$_POST['titulo']);
$editar->bindParam(':des',$_POST['descripcion']);
$editar->bindParam(':url',$_POST['url']);
$editar->bindParam(':id',$_POST['id']);

if($editar->execute()){
	echo "Registro actualizado.";
	$editar=null;
	$hsr=null;
} else {
	echo "Ocurrio un error al actualizar el proyecto seleccionado, intenta de nuevo más tarde";
}
?>