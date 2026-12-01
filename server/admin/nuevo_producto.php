<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrar Producto - Catálogo de Libros</title>
  <style>
    .form-registro-producto {
      box-sizing: border-box;
      font-family: system-ui, -apple-system, sans-serif;
      max-width: 650px;
      margin: 0 auto;
      padding: 1.5rem;
    }
    .form-registro-producto *,
    .form-registro-producto *::before,
    .form-registro-producto *::after {
      box-sizing: inherit;
    }
    .form-registro-producto h2 {
      margin-top: 0;
      margin-bottom: 1.25rem;
    }
    .form-registro-producto .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }
    .form-registro-producto .form-group {
      display: flex;
      flex-direction: column;
    }
    .form-registro-producto .form-group.full-width {
      grid-column: 1 / -1;
    }
    .form-registro-producto label {
      font-size: 0.875rem;
      font-weight: 600;
      margin-bottom: 0.35rem;
    }
    .form-registro-producto input[type="text"],
    .form-registro-producto input[type="number"],
    .form-registro-producto select {
      padding: 0.5rem 0.65rem;
      border: 1px solid #cbd5e1;
      border-radius: 4px;
      font-size: 0.95rem;
    }
    .form-registro-producto .checkbox-group {
      flex-direction: row;
      align-items: center;
      gap: 0.5rem;
      margin-top: 0.5rem;
    }
    .form-registro-producto .checkbox-group input {
      width: 1.1rem;
      height: 1.1rem;
      margin: 0;
    }
    .form-registro-producto .checkbox-group label {
      margin-bottom: 0;
    }
    .form-registro-producto button[type="submit"] {
      margin-top: 1.25rem;
      padding: 0.65rem 1.25rem;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
    }
    @media (max-width: 540px) {
      .form-registro-producto .form-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <?php require "menu.php" ?>

  <form class="form-registro-producto" action="guardar_producto.php" method="POST" enctype="multipart/form-data" >
    <h2>Registrar Nuevo Libro</h2>

    <div class="form-grid">

      <div class="form-group">
        <label for="portada">PORTADA:</label>
        <input type="file" id="portada" name="portada">
      </div>
      <br/>

      <div class="form-group">
        <label for="isbn">ISBN</label>
        <input type="text" id="isbn" name="isbn" maxlength="17" placeholder="Ej. 978-84-376-0494-7">
      </div>

      <div class="form-group">
        <label for="categoria">Categoría</label>
        <input type="text" id="categoria" name="categoria" maxlength="80" placeholder="Ej. Novela histórica">
      </div>

      <div class="form-group full-width">
        <label for="titulo">Título</label>
        <input type="text" id="titulo" name="titulo" maxlength="200" placeholder="Título completo del libro">
      </div>

      <div class="form-group">
        <label for="autor">Autor</label>
        <input type="text" id="autor" name="autor" maxlength="150" placeholder="Nombre del autor/a">
      </div>

      <div class="form-group">
        <label for="editorial">Editorial</label>
        <input type="text" id="editorial" name="editorial" maxlength="120" placeholder="Nombre de la editorial">
      </div>

      <div class="form-group">
        <label for="anio_publicacion">Año de publicación</label>
        <input type="number" id="anio_publicacion" name="anio_publicacion" min="1901" max="2155" placeholder="Ej. 2024">
      </div>

      <div class="form-group">
        <label for="idioma">Idioma</label>
        <input type="text" id="idioma" name="idioma" maxlength="30" value="Español">
      </div>

      <div class="form-group">
        <label for="formato">Formato</label>
        <select id="formato" name="formato">
          <option value="Tapa blanda" selected>Tapa blanda</option>
          <option value="Tapa dura">Tapa dura</option>
          <option value="Bolsillo">Bolsillo</option>
          <option value="Edición especial">Edición especial</option>
        </select>
      </div>

      <div class="form-group">
        <label for="precio">Precio (€)</label>
        <input type="number" id="precio" name="precio" step="0.01" min="0" max="999999.99" placeholder="0.00">
      </div>

      <div class="form-group">
        <label for="stock">Stock inicial</label>
        <input type="number" id="stock" name="stock" min="0" step="1" value="0">
      </div>

      <div class="form-group checkbox-group">
        <input type="checkbox" id="activo" name="activo" value="1" checked>
        <label for="activo">Producto activo en catálogo</label>
      </div>
    </div>

    <button type="submit">Guardar producto</button>
  </form>

</body>
</html>