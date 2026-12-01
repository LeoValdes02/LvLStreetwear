<?php 

require "../conexion/conexion.php";
$nuevoProducto = R::dispense("productos");
//entre [] pongo la columna
$nuevoProducto->isbn = $_POST["isbn"]; // ->  es como el . en java 
// por ejemplo en java: usuario.nombre  se pondria en php $usuario->nombre
$nuevoProducto->titulo = $_POST["titulo"];
$nuevoProducto->autor = $_POST["autor"];
$nuevoProducto->editorial = $_POST["editorial"];
$nuevoProducto->categoria = $_POST["categoria"];
//el resto de campos por hacer...

//tambien habria que validar datos
$id_generada = R::store($nuevoProducto);

//vamos a guardar la imagen en la siguiente ruta:
move_uploaded_file($_FILES["portada"]["tmp_name"] , "../imagenes/$id_generada.jpg");
require "registro_ok.php";