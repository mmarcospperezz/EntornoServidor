<?php
require_once $_SERVER["DOCUMENT_ROOT"]."clases/Planta.php";

class Arbol extends Planta {
    private bool $perenne;

    public function __construct(string $especie, float $altura, bool $perenne) {
        parent::__construct($especie, $altura);
        $this->perenne = $perenne;
    }

    public function isPerenne(): bool {
        return $this->perenne;
    }

    public function __toString(): string {
        $textoPerenne = $this->perenne ? "Sí es perenne" : "No es perenne";
        return "{$this->especie}: altura {$this->altura} cm. {$textoPerenne}.";
    }
}
?>
