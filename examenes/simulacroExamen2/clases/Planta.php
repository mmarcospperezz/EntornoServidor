<?php
abstract class Planta {
    protected string $especie;
    protected float $altura;

    public function __construct(string $especie, float $altura) {
        $this->especie = $especie;
        $this->altura = $altura;
    }

    public function crecer(float $centimetros): void {
        $this->altura += $centimetros;
    }

    public function getEspecie(): string {
        return $this->especie;
    }

    public function getAltura(): float {
        return $this->altura;
    }

    public function __toString(): string {
        return "{$this->especie}: altura {$this->altura} cm.";
    }
}
?>
