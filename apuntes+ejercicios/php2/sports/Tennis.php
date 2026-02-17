<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/sports/Sport.php';

class Tennis extends Sport{

    public function __construct(
        private string $court,
        private $rackets,
        $type,
        $contact,
        $numPlayers
    ){
        parent::__construct($type, $contact, $numPlayers);
    }

    public function play(): string {
        return "Estoy jugando al tenis!";
    }

    //toString
    public function __toString(): string {
        return parent::__toString() . ", Tipo de cancha: " . $this->court . ", Número de raquetas: " . count($this->rackets);
    }
}