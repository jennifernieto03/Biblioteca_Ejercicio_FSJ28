<?php
// clases/Autor.php
require_once 'EntidadBase.php';

class Autor extends EntidadBase {
    private $nombre;

    public function __construct($nombre) {
        $this->nombre = $nombre;
    }

    public function getNombre() { return $this->nombre; }

    public function toArray() {
        return ['nombre' => $this->nombre];
    }
}
