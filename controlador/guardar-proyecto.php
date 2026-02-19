<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

if($_SERVER['REQUEST_METHOD'] == 'POST'){

$insertar=$hsr->prepare("INSERT INTO proyecto VALUES(DEFAULT,:titulo,:des,:lin)");
$insertar->bindParam(':titulo',$_POST['titulo']);
$insertar->bindParam(':des',$_POST['descripcion']);
$insertar->bindParam(':lin',$_POST['linea']);


if ($insertar->execute()) {
	echo "Registro guardado";
	$insertar=null;
	$hsr=null;
} else {
	echo "Ocurrio un error al guardar el proyecto, intenta de nuevo más tarde";
}

} else {
  header('location: ../add-project.html');
}
?>