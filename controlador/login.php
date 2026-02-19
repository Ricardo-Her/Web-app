<?php
include "conexion.php";
date_default_timezone_set('America/Mexico_City');
  
//recibir los datos del usuario
if($_POST['correo']=='' or $_POST['password']=='') { 
  echo "Aun no has escrito el correo o la contraseña.";
} elseif(isset($_POST['correo'])) { 
  //Comprobacion del envio del nombre de usuario y password
  $correo=$_POST['correo']; 
  $password=$_POST['password']; 
  //Obtener datos del usuario
  $resul = $hsr->prepare("SELECT * FROM usuario WHERE correo=:cor");
  $resul->bindParam(':cor', $correo);
  $resul->execute();
  $datos=$resul->fetch();

  if($datos['contrasenia'] != $password or $datos['correo'] != $correo) { 
    echo "Tu usuario y/o contraseña son incorrectos.";
  } else { 
    session_start(); // <------- 
    $_SESSION["nombre"] = $datos['nombre'].' '.$datos['ap_paterno'].' '.$datos['ap_materno'];
    $_SESSION["imagen"] = $datos['img']; 
    $_SESSION["correo"] = $datos['correo']; 
    $_SESSION['rol'] = $datos['rol_usuario'];
    $_SESSION['proyecto'] = $datos['proyecto_id'];
  }
  $hsr=null;
  $resul=null;
}
?>