<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

if($_SERVER['REQUEST_METHOD'] == 'POST'){

$usuario=1;

$insertar=$hsr->prepare("INSERT INTO enlace VALUES(DEFAULT,DEFAULT,:titulo,:url,:des,:user)");
$insertar->bindParam(':titulo',$_POST['titulo']);
$insertar->bindParam(':url',$_POST['url']);
$insertar->bindParam(':des',$_POST['descripcion']);
$insertar->bindParam(':user',$usuario);


if ($insertar->execute()) {
	echo "Registro guardado";
	$insertar=null;
	$hsr=null;
} else {
	echo "Ocurrio un error al guardar el link, intenta de nuevo más tarde";
}

} else {
  header('location: ../add-link.html');
}
?>