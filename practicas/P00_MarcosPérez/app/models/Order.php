<?php
require_once "OrderLine.php";

class Order {
    private int $id;
    private DateTime $date;
    private User $user;
    private array $items;

    public function __construct(int $id, int $user) {
        $this->id = $id;
        $this->userId = $user;
        $this->date = new DateTime();
        $this->items = [];
    }

     // Getters y Setters
    public function getId(): int {return $this->id;}

	public function getDate(): DateTime {return $this->date;}

	public function getUser(): User {return $this->user;}

	public function getItems(): array {return $this->items;}

	public function setId(int $id): void {$this->id = $id;}

	public function setDate(DateTime $date): void {$this->date = $date;}

	public function setUser(User $user): void {$this->user = $user;}

	public function setItems(array $items): void {$this->items = $items;}

	

    public function addProduct(Product $product, int $qty): void {
        $this->items[] = new OrderLine($product, $qty);
    }

    public function removeProduct(Product $product): void {
        $this->items = array_filter($this->items, fn($line) => $line->getProduct() !== $product);
    }

    public function calculateTotalAmount(): float {
        $total = 0;
        foreach ($this->items as $line) {
            $total += $line->calculateLineTotal();
        }
        return $total;
    }

    public function __toString(): string {
        return "Order #{$this->id} - Total: " . number_format($this->calculateTotalAmount(), 2) . "€";
    }
}
