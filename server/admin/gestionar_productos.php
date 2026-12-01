<?php

// usar red bean para pedir los productos que hay 
require "../conexion/conexion.php";

//si he recibido como parametro un id_borrar antes de nada, borro dicho registro
if (isset($_GET["idBorrar"])) {
    //por seguridad voy a comprobar que la id sea un numero para dificultar inyeccion
    $idBorrar = filter_var($_GET["idBorrar"], FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1]
    ]);
    if ($idBorrar !== false) {
        R::exec(
            "delete from productos where id = ? ",
            [$idBorrar]
        );
        //hay que borrar tambien la imagen del producto
        $ruta_imagen = "../server/imagenes/$idBorrar.jpg";
        if( is_file($ruta_imagen) ){
            unlink($ruta_imagen);
        }
    }
}


$libros = R::getAll("select * from productos order by id desc");
// listarlos en gestionar_productos_html.php
// este ultimo php usara gestionar_productos_elemento_html.php por cada producto
require "gestionar_productos_html.php";
