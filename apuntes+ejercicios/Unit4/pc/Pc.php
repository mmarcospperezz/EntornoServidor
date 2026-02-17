<?php
class Pc{
    function __construct(
        private string $id,
        private string $brand,
        private float $price,
        private string $owner,
        private array $components = [],
    ) {}

    public function getId(): string {
        return $this->id;
    }
    public function getBrand(): string {
        return $this->brand;
    }
    public function getPrice(): float {
        return $this->price;
    }
    public function getOwner(): string {
        return $this->owner;
    }
    public function getComponents(): array {
        return $this->components;
    }
    public function setComponents(array $components): void {
        $this->components = $components;
    }
    public function __toString(): string {
        return "Pc (
        id: $this->id, 
        brand: $this->brand, 
        price: $this->price, 
        owner: $this->owner, 
        components: [" . implode(", ", $this->components) . "]
        )";
    }

    public function addComponent(Component $component): void {
        $this->components[] = $component;
    }
    

    
}