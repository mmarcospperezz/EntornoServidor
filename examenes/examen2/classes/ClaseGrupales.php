<?php
class ClaseGrupal extends Clase{
    public bool $cardio = true;
    
    public function __construct(int $codigo, string $name, int $duracion, bool $cardio) {
        parent::__construct($codigo, $name , $duracion);
        $this->cardio = $cardio;
    }

    public function getCardio(): bool {return $this->cardio;}
    public function setCardio(bool $cardio): void {$this->cardio = $cardio;}
}
?>