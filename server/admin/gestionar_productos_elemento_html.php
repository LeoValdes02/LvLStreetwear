<div style="margin: 10px;">
    <img src="../imagenes/<?= $libro["id"] ?>.jpg" style="height:80px" alt=""><br>
    titulo: <?= $libro["titulo"] ?> <br>
    autor: <?= $libro["autor"] ?> <br>
    categoria: <?= $libro["categoria"] ?> <br>
    precio: <?= $libro["precio"] ?> <br>
    <a onclick="return confirm('estas seguro?')" href="?idBorrar=<?= $libro["id"] ?>">BORRAR</a><br>
    <a href="editar_producto.php?idProducto=<?=  $libro["id"] ?>">EDITAR</a><br>
</div>