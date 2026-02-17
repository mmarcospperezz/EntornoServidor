<?php
require_once $_SERVER["DOCUMENT_ROOT"]."clases/Planta.php";

class Flor extends Planta {
    private string $mesFloracion;

    public function __construct(string $especie, float $altura, string $mesFloracion) {
        parent::__construct($especie, $altura);
        $this->mesFloracion = $mesFloracion;
    }

    public function getMesFloracion(): string {
        return $this->mesFloracion;
    }

    public function __toString(): string {
        return "{$this->especie}: altura {$this->altura} cm. Su mes de floración es {$this->mesFloracion}.";
    }
}
?>
