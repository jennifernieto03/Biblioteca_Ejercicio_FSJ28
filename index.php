<?php
require_once './clases/Libro.php';
require_once './clases/Biblioteca.php';

$biblioteca = new Biblioteca('./datos/libros.json');

// Buscar libros si se ingresó un término
$libros = isset($_GET['busqueda']) ? $biblioteca->buscar($_GET['busqueda']) : $biblioteca->getLibros();
$estadisticas = $biblioteca->getEstadisticas();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Biblioteca en Línea</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-4">
  <h2 class="mb-3">📚 Biblioteca en Línea</h2>
  <p>Gestiona tu colección de libros de manera fácil y eficiente</p>

  <!-- Barra de búsqueda -->
  <form method="GET" class="input-group mb-4">
    <input type="text" name="busqueda" class="form-control" placeholder="Buscar libros por título, autor o género...">
    <button class="btn btn-dark">Buscar</button>
  </form>

  <!-- Botón agregar -->
  <button class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#modalAgregar">+ Agregar Libro</button>

  <!-- Estadísticas -->
  <div class="row mb-4 text-center">
    <div class="col"><div class="border p-3 bg-white rounded">📚<br>Total: <strong><?= $estadisticas['total'] ?></strong></div></div>
    <div class="col"><div class="border p-3 bg-white rounded text-success">✔<br>Disponibles: <strong><?= $estadisticas['disponibles'] ?></strong></div></div>
    <div class="col"><div class="border p-3 bg-white rounded text-danger">🚫<br>Prestados: <strong><?= $estadisticas['prestados'] ?></strong></div></div>
  </div>

  <!-- Lista de libros -->
  <div class="row">
    <?php foreach ($libros as $libro): ?>
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($libro->getTitulo()) ?></h5>
            <h6 class="card-subtitle mb-2 text-muted">por <?= htmlspecialchars($libro->getAutor()) ?></h6>
            <span class="badge bg-secondary"><?= $libro->getGenero() ?></span>
            <span class="badge bg-<?= $libro->getEstado() === 'Disponible' ? 'success' : 'danger' ?>">
              <?= $libro->getEstado() ?>
            </span>
            <p class="mt-2 mb-1"><strong>ISBN:</strong> <?= $libro->getISBN() ?></p>
            <p><strong>Año:</strong> <?= $libro->getAnio() ?></p>
            <p><?= htmlspecialchars($libro->getDescripcion()) ?></p>

            <!-- Botones -->
            <div class="d-flex gap-2 mt-2">
              <form method="POST" action="controladores/eliminar.php">
                <input type="hidden" name="isbn" value="<?= $libro->getISBN() ?>">
                <button class="btn btn-sm btn-outline-danger">🗑️</button>
              </form>

              <?php if ($libro->getEstado() === 'Disponible'): ?>
                <form method="POST" action="controladores/prestar.php">
                  <input type="hidden" name="isbn" value="<?= $libro->getISBN() ?>">
                  <button class="btn btn-sm btn-outline-primary">📖</button>
                </form>
              <?php endif; ?>

              <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEditar<?= $libro->getISBN() ?>">✏️</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Editar -->
      <div class="modal fade" id="modalEditar<?= $libro->getISBN() ?>" tabindex="-1">
        <div class="modal-dialog">
          <form method="POST" action="controladores/editar.php" class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Editar Libro</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <input type="hidden" name="isbn" value="<?= $libro->getISBN() ?>">
              <input name="titulo" class="form-control mb-2" value="<?= htmlspecialchars($libro->getTitulo()) ?>" required>
              <input name="autor" class="form-control mb-2" value="<?= htmlspecialchars($libro->getAutor()) ?>" required>
              <input name="genero" class="form-control mb-2" value="<?= htmlspecialchars($libro->getGenero()) ?>" required>
              <input name="anio" type="number" class="form-control mb-2" value="<?= $libro->getAnio() ?>" required>
              <select name="estado" class="form-select mb-2">
                <option value="Disponible" <?= $libro->getEstado() === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                <option value="Prestado" <?= $libro->getEstado() === 'Prestado' ? 'selected' : '' ?>>Prestado</option>
              </select>
              <textarea name="descripcion" class="form-control"><?= htmlspecialchars($libro->getDescripcion()) ?></textarea>
            </div>
            <div class="modal-footer">
              <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button class="btn btn-dark">Guardar cambios</button>
            </div>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Modal Agregar -->
<div class="modal fade" id="modalAgregar" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="controladores/agregar.php" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Agregar Libro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input name="titulo" class="form-control mb-2" placeholder="Título" required>
        <input name="autor" class="form-control mb-2" placeholder="Autor" required>
        <input name="isbn" class="form-control mb-2" placeholder="ISBN" required>
        <input name="genero" class="form-control mb-2" placeholder="Género" required>
        <input name="anio" type="number" class="form-control mb-2" placeholder="Año" required>
        <select name="estado" class="form-select mb-2">
          <option value="Disponible">Disponible</option>
          <option value="Prestado">Prestado</option>
        </select>
        <textarea name="descripcion" class="form-control" placeholder="Descripción"></textarea>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-dark">Agregar libro</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
