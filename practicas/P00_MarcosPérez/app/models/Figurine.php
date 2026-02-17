<?php
require_once "Product.php";

class Figurine extends Product {
    private string $material;
    private string $dimensions;
    private string $series;

    public function __construct(string $name, float $price, int $stock, string $description, string $material, string $dimensions, string $series) {
        parent::__construct($name, $price, $stock, $description);
        $this->material = $material;
        $this->dimensions = $dimensions;
        $this->series = $series;
    }

     // Getters y Setters
    public function getMaterial(): string { return $this->material; }
    public function setMaterial(string $material): void { $this->material = $material; }

    public function getDimensions(): string { return $this->dimensions; }
    public function setDimensions(string $dimensions): void { $this->dimensions = $dimensions; }

    public function getSeries(): string { return $this->series; }
    public function setSeries(string $series): void { $this->series = $series; }

    public function calculateVAT(): float {
        return $this->price * 0.21;
    }
}
