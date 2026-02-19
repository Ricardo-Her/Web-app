<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

if($_SERVER['REQUEST_METHOD'] == 'POST'){

$eliminar=$hsr->prepare("DELETE FROM linea WHERE linea_id=:id");
$eliminar->bindParam(':id',$_POST['id']);

if($eliminar->execute()){
	echo "Línea de investigación eliminada.";
	$eliminar=null;
	$hsr=null;
} else {
	echo "Ocurrio un error al eliminar al línea de investigación, intenta de nuevo más tarde";
}

} else {
  header('location: ../add-line.html');
}
?>