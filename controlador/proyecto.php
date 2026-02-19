<?php
include 'conexion.php';
date_default_timezone_set('America/Mexico_City');

$opcion = $_POST['opc'];

switch ($opcion) {
	case 'guardar':
		$linea=1;

		$insertar=$hsr->prepare("INSERT INTO proyecto VALUES(DEFAULT,:titulo,:des,:lin)");
		$insertar->bindParam(':titulo',$_POST['titulo']);
		$insertar->bindParam(':des',$_POST['descripcion']);
		$insertar->bindParam(':lin',$linea);

		if ($insertar->execute()) {
			echo "Registro guardado";
			$insertar=null;
			$hsr=null;
		} else {
			echo "Ocurrio un error al guardar el proyecto, intenta de nuevo más tarde";
		}
		break;
	
	case 'eliminar':
		$eliminar=$hsr->prepare("DELETE FROM proyecto WHERE proyecto_id=:id");
		$eliminar->bindParam(':id',$_POST['id']);

		if($eliminar->execute()){
			echo "Registro eliminado";
			$eliminar=null;
			$hsr=null;
		} else {
			echo "Ocurrio un error al eliminar el proyecto, intenta de nuevo más tarde";
		}
		break;

	case 'actualizar':
		$editar=$hsr->prepare("UPDATE proyecto SET titulo=:tit, descripcion=:des WHERE proyecto_id=:id");
		$editar->bindParam(':tit',$_POST['titulo']);
		$editar->bindParam(':des',$_POST['descripcion']);
		$editar->bindParam(':id',$_POST['id']);

		if($editar->execute()){
			echo "Registro actualizado.";
			$editar=null;
			$hsr=null;
		} else {
			echo "Ocurrio un error al actualizar el proyecto seleccionado, intenta de nuevo más tarde";
		}
		break;

	case 'cargardatos':
		$consultar=$hsr->prepare("SELECT * FROM proyecto WHERE proyecto_id=:id");
		$consultar->bindParam(':id',$_POST['id']);
		$consultar->execute();
		$proyecto=$consultar->fetchAll(PDO::FETCH_ASSOC);
		echo json_encode($proyecto[0]);

		$consultar=null;
		$hsr=null;
		break;

	default:
		$consultar=$hsr->prepare("SELECT * FROM proyecto");
		$consultar->execute();
		$proyectos=$consultar->fetchAll(PDO::FETCH_ASSOC);
		echo json_encode($proyectos);

		$consultar=null;
		$hsr=null;
		break;
}
?>