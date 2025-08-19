<?php
// buscar.php
require_once 'clases/Biblioteca.php';

$busqueda = $_GET['q'] ?? "";
$biblioteca = new Biblioteca();
$resultados = $biblioteca->buscarPorTitulo($busqueda);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buscar Libro</title>
</head>
<body>
    <h1>Buscar Libro</h1>
    <form method="GET">
        <input type="text" name="q" value="<?php echo htmlspecialchars($busqueda); ?>">
        <button type="submit">Buscar</button>
    </form>

    <ul>
        <?php foreach ($resultados as $libro): ?>
            <li>
                <?php echo $libro->getTitulo(); ?> - <?php echo $libro->getAutor(); ?>
                <?php echo $libro->estaDisponible() ? "(Disponible)" : "(Prestado)"; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
