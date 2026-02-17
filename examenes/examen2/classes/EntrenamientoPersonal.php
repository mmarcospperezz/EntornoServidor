<?php
class EntrenamientoPersonal extends Clase{
    public string $profe;
    
    public function __construct(int $codigo, string $name, int $duracion, string $profe) {
        parent::__construct($codigo, $name , $duracion);
        $this->profe = $profe;
    }

    public function getProfe(): string {return $this->profe;}
    public function setProfe(string $profe): void {$this->profe = $profe;}

    
}
?>