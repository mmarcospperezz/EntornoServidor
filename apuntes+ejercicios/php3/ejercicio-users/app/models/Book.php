<?php
class Book{
    function __construct(
        private string $isbn,
        private string $title,
        private string $author,
        private int $pages,
        private array $genero = [], 

    ){}
}