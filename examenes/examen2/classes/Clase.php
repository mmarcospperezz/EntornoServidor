<?php
abstract class Clase{
    public int $codigo;
    public string $nombre;
    public int $duracion;

    public function __construct(int $codigo, string $nombre, int $duracion){
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->duracion = $duracion;
    }

    public function getCodigo(): int {return $this->codigo;}

	public function getNombre(): string {return $this->nombre;}

	public function getDuracion(): int {return $this->duracion;}

	public function setCodigo(int $codigo): void {$this->codigo = $codigo;}

	public function setNombre(string $nombre): void {$this->nombre = $nombre;}

	public function setDuracion(int $duracion): void {$this->duracion = $duracion;}
}
?>