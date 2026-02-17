<?php
require_once "Product.php";

class Clothing extends Product {
    private string $size;
    private string $color;
    private array $materials;

    public function __construct(string $name, float $price, int $stock, string $description, string $size, string $color) {
        parent::__construct($name, $price, $stock, $description);
        $this->size = $size;
        $this->color = $color;
        $this->materials = [];
    }

    // Getters y Setters
    public function getSize(): string { return $this->size; }
    public function setSize(string $size): void { $this->size = $size; }

    public function getColor(): string { return $this->color; }
    public function setColor(string $color): void { $this->color = $color; }

    public function getMaterials(): array { return $this->materials; }

    public function calculateVAT(): float {
        return $this->price * 0.21;
    }

    public function addMaterial(string $mat): void {
        $this->materials[] = $mat;
    }

    public function removeMaterial(string $mat): void {
        $this->materials = array_filter($this->materials, fn($m) => $m !== $mat);
    }
}
