<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/classes/ClaseGrupal.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/classes/EntrenamientoPersonal.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/classes/Clase.php';
class Cliente{
    public int $id;
    public string $name;
    public  array $actividades ;
    
	public function __construct(int $id, string $name, array $actividades){
        $this->id = $id;
        $this->name = $name;
        $this->actividades = [];
    }

    public function getId(): int {return $this->id;}

	public function getName(): string {return $this->name;}

	public function getActividades(): array { return $this->actividades; }
    public function setId(int $id): void {$this->id = $id;}

	public function setName(string $name): void {$this->name = $name;
}

public function addActividad(array $actividades): void{
        $this->actividades[] = $actividades;
}

public function estaInscrito($codigoActividad) {
        foreach ($this->actividades as $act) {
            if ($act->getCodigo() == $codigoActividad) {
                return true;
            }
        }
        return false;
    }

public function __toString(): string{
    return "Id de cliente: " . $this->id 
    . ", Nombre: " . $this->name
    . ", Actividades:" . $this->actividades;
}
}

?>