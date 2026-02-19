<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

if($_SERVER['REQUEST_METHOD'] == 'POST'){

$linea=1;

$insertar=$hsr->prepare("INSERT INTO linea VALUES(DEFAULT,:titulo,:des)");
$insertar->bindParam(':titulo',$_POST['titulo']);
$insertar->bindParam(':des',$_POST['descripcion']);


if ($insertar->execute()) {
	echo "Línea guardada.";
	$insertar=null;
	$hsr=null;
} else {
	echo "Ocurrio un error al guardar la línea, intenta de nuevo más tarde";
}

} else {
  header('location: ../add-line.html');
}
?>