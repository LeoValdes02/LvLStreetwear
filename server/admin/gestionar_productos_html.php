<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php include("menu.php"); ?>
<div>
    Gestion de los productos de la tienda
</div>
<?php 
foreach($libros as $libro){
    require("gestionar_productos_elemento_html.php");
}
?>

</body>
</html>