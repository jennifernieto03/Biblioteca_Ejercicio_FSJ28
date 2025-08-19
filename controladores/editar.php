<?php
require_once '../clases/Biblioteca.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn = $_POST['isbn'];
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $genero = $_POST['genero'];
    $anio = $_POST['anio'];
    $estado = $_POST['estado'];
    $descripcion = $_POST['descripcion'];

    $rutaArchivo = '../datos/libros.json';

    $biblioteca = new Biblioteca($rutaArchivo);
    $libros = $biblioteca->getLibros();

    foreach ($libros as $libro) {
        if ($libro->getISBN() === $isbn) {
            $libro->setTitulo($titulo);
            $libro->setAutor($autor);
            $libro->setGenero($genero);
            $libro->setAnio((int)$anio);
            $libro->setEstado($estado);
            $libro->setDescripcion($descripcion);
            break;
        }
    }

    // Guardar cambios en el JSON
    $biblioteca->guardar($rutaArchivo);
}

// Redirigir al index
header('Location: ../index.php');
exit;
