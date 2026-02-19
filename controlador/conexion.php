<?php
/* Conectar a una base de datos MySQL invocando al controlador */
$cadena = 'mysql:dbname=proyectowebapp;host=localhost;charset=utf8;port=3309';
$usuario = 'root';
$contraseña = '';
try {
    $hsr = new PDO($cadena, $usuario, $contraseña);
    $hsr->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Falló la conexión: ' . $e->getMessage();
}
?>