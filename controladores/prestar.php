<?php
require_once '../clases/Biblioteca.php';

$biblioteca = new Biblioteca('../datos/libros.json');
$biblioteca->prestarLibro($_POST['isbn']);
$biblioteca->guardar('../datos/libros.json');

header('Location: ../index.php');
