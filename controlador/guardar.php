<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	$usuario = 1;

$insertar=$hsr->prepare("INSERT INTO Enlaces VALUES(DEFAULT,default,:titulo,:url,:com,:id)");
$insertar->bindParam(':titulo',$_POST['titulo']);
$insertar->bindParam(':url',$_POST['url']);
$insertar->bindParam(':com',$_POST['descripcion']);
$insertar->bindParam(':id',$usuario);


if ($insertar->execute()) {
	echo "Registro guardado";
	$insertar=null;
	$hsr=null;
} else {
	echo "Ocurrio un error al guardar, intenta de nuevo más tarde";
}

} else {
  header('location: ../enlaces.html');
}
?>