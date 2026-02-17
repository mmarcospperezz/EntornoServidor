<?php
require_once "Product.php";

class ComicBook extends Product {
    private string $isbn;
    private string $author;
    private int $pages;

    public function __construct(string $name, float $price, int $stock, string $description, string $isbn, string $author, int $pages) {
        parent::__construct($name, $price, $stock, $description);
        $this->isbn = $isbn;
        $this->author = $author;
        $this->pages = $pages;
    }

     // Getters y Setters
    public function getIsbn(): string { return $this->isbn; }
    public function setIsbn(string $isbn): void { $this->isbn = $isbn; }

    public function getAuthor(): string { return $this->author; }
    public function setAuthor(string $author): void { $this->author = $author; }

    public function getPages(): int { return $this->pages; }
    public function setPages(int $pages): void { $this->pages = $pages; }

    public function calculateVAT(): float {
        return $this->price * 0.04; // IVA reducido para libros
    }
}
