<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/sports/Sport.php';
class Rugby extends Sport{
    private string $teamName;

    public function __construct($teamName, $type, $contact, $numPlayers) {
        parent::__construct($type, $contact, $numPlayers);
        $this->teamName = $teamName;
}

public function play(): string {
        return "Estoy jugando al rugby!";
    }

    //toString
    public function __toString(): string {
        return parent::__toString() . ", Nombre del equipo: " . $this->teamName;
    }
}
