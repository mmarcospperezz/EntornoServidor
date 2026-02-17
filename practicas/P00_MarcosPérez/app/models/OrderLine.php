<?php
require_once "Product.php";

class OrderLine {
    private Product $product;
    private int $quantity;

    public function __construct(Product $product, int $quantity) {
        $this->product = $product;
        $this->quantity = $quantity;
    }

    // Getters y Setters
    public function getProduct(): Product { return $this->product; }
    public function setProduct(Product $product): void { $this->product = $product; }

    public function getQuantity(): int { return $this->quantity; }
    public function setQuantity(int $quantity): void { $this->quantity = $quantity; }

    public function calculateLineTotal(): float {
        return $this->product->calculateFinalPrice() * $this->quantity;
    }
}
