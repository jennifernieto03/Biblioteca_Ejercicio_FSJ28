<?php
require_once '../clases/Libro.php';
require_once '../clases/Biblioteca.php';

$biblioteca = new Biblioteca('../datos/libros.json');

$libro = new Libro(
  $_POST['titulo'],
  $_POST['autor'],
  $_POST['isbn'],
  $_POST['genero'],
  $_POST['anio'],
  $_POST['estado'],
  $_POST['descripcion']
);

$biblioteca->agregarLibro($libro);
$biblioteca->guardar('../datos/libros.json');

header('Location: ../index.php');
