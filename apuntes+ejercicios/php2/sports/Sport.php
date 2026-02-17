<?php
abstract class Sport{
    protected string $name;
    protected bool $contact;
    private int $numPlayers;


public function __construct(string $name, bool $contact, int $numPlayers){
    $this->name = $name;
    $this->contact = $contact;
    $this->numPlayers = $numPlayers;
}

public function getName(): string {return $this->name;}

public function getContact(): bool {return $this->contact;}

public function getNumPlayers(): int {return $this->numPlayers;}

public function setName(string $name): void {$this->name = $name;}

public function setContact(bool $contact): void {$this->contact = $contact;}

public function setNumPlayers(int $numPlayers): void {$this->numPlayers = $numPlayers;}


public function addPlayers(int $num) : int {
    $this->numPlayers += $num;
    return $this->numPlayers;
}

public abstract function play(): string;

//toString
public function __toString(): string {
    return "Deporte: " . $this->name . ", Contacto: " . ($this->contact ? "Sí" : "No") . ", Número de jugadores: " .
    $this->numPlayers;
}










}
