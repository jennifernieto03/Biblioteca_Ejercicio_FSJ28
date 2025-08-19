<?php
class Libro {
    private $titulo;
    private $autor;
    private $isbn;
    private $genero;
    private $anio;
    private $estado;
    private $descripcion;

    public function __construct($titulo, $autor, $isbn, $genero, $anio, $estado, $descripcion) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->isbn = $isbn;
        $this->genero = $genero;
        $this->anio = $anio;
        $this->estado = $estado;
        $this->descripcion = $descripcion;
    }

    public function getISBN() { return $this->isbn; }
    public function getTitulo() { return $this->titulo; }
    public function getAutor() { return $this->autor; }
    public function getGenero() { return $this->genero; }
    public function getAnio() { return $this->anio; }
    public function getEstado() { return $this->estado; }
    public function getDescripcion() { return $this->descripcion; }

    public function setEstado($estado) {
        $this->estado = $estado;
    }

    public function toArray() {
        return [
            'titulo' => $this->titulo,
            'autor' => $this->autor,
            'isbn' => $this->isbn,
            'genero' => $this->genero,
            'anio' => $this->anio,
            'estado' => $this->estado,
            'descripcion' => $this->descripcion,
        ];
    }

    public function setTitulo($titulo) {
    $this->titulo = $titulo;
}

public function setAutor($autor) {
    $this->autor = $autor;
}

public function setGenero($genero) {
    $this->genero = $genero;
}

public function setAnio($anio) {
    $this->anio = $anio;
}


public function setDescripcion($descripcion) {
    $this->descripcion = $descripcion;
}

}
