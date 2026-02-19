<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

if($_SERVER['REQUEST_METHOD'] == 'POST'){

$eliminar=$hsr->prepare("DELETE FROM enlace WHERE enlace_id=:id");
$eliminar->bindParam(':id',$_POST['id']);

if($eliminar->execute()){
	echo "Registro eliminado";
	$eliminar=null;
	$hsr=null;
} else {
	echo "Ocurrio un error al eliminar el proyecto, intenta de nuevo más tarde";
}

} else {
  header('location: ../add-link.html');
}
?>