<?php
require_once 'Libro.php';

class Biblioteca {
    private $libros = [];

    public function __construct($archivo) {
        if (file_exists($archivo)) {
            $data = json_decode(file_get_contents($archivo), true);
            foreach ($data as $libroData) {
                $this->libros[] = new Libro(...array_values($libroData));
            }
        }
    }

    public function agregarLibro($libro) {
        $this->libros[] = $libro;
    }

    public function eliminarLibro($isbn) {
        $this->libros = array_filter($this->libros, fn($l) => $l->getISBN() !== $isbn);
    }

    public function buscar($query) {
        return array_filter($this->libros, function($libro) use ($query) {
            return stripos($libro->getTitulo(), $query) !== false ||
                   stripos($libro->getAutor(), $query) !== false ||
                   stripos($libro->getGenero(), $query) !== false;
        });
    }

    public function prestarLibro($isbn) {
        foreach ($this->libros as $libro) {
            if ($libro->getISBN() === $isbn && $libro->getEstado() === 'Disponible') {
                $libro->setEstado('Prestado');
                return true;
            }
        }
        return false;
    }

    public function guardar($archivo) {
        $data = array_map(fn($l) => $l->toArray(), $this->libros);
        file_put_contents($archivo, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function getEstadisticas() {
        return [
            'total' => count($this->libros),
            'disponibles' => count(array_filter($this->libros, fn($l) => $l->getEstado() === 'Disponible')),
            'prestados' => count(array_filter($this->libros, fn($l) => $l->getEstado() === 'Prestado')),
        ];
    }

    public function getLibros() {
        return $this->libros;
    }
    
}
