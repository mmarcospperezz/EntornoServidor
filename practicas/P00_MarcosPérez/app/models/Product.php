<?php

abstract class Product {
    protected int $id;
    protected string $name;
    protected float $price;
    protected int $stock;
    protected string $description;

    public function __construct(string $name, float $price, int $stock, string $description) {
        $this->id = 0;
        $this->name = $name;
        $this->price = $price;
        $this->stock = $stock;
        $this->description = $description;
    }

     // Getters y Setters
    public function getId(): int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): void { $this->name = $name; }

    public function getPrice(): float { return $this->price; }
    public function setPrice(float $price): void { $this->price = $price; }

    public function getStock(): int { return $this->stock; }
    public function setStock(int $stock): void { $this->stock = $stock; }

    public function getDescription(): string { return $this->description; }
    public function setDescription(string $description): void { $this->description = $description; }

    public abstract function calculateVAT(): float;

    public function calculateFinalPrice(): float {
        return $this->price + $this->calculateVAT();
    }

    public function updateStock(int $quantity): void {
        $this->stock += $quantity;
    }

    public function __toString(): string {
        return "{$this->name} ({$this->price}€, Stock: {$this->stock})";
    }

   
}
