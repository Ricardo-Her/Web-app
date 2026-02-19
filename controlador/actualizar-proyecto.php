<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

$editar=$hsr->prepare("UPDATE proyecto SET titulo=:tit, descripcion=:des, linea_id=:lin WHERE proyecto_id=:id");
$editar->bindParam(':tit',$_POST['titulo']);
$editar->bindParam(':des',$_POST['descripcion']);
$editar->bindParam(':id',$_POST['id']);
$editar->bindParam(':lin',$_POST['linea']);

if($editar->execute()){
	echo "Registro actualizado.";
	$editar=null;
	$hsr=null;
} else {
	echo "Ocurrio un error al actualizar el proyecto seleccionado, intenta de nuevo más tarde";
}
?>