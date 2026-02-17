<?php

 abstract class Polygon {
     private float $side;

     public function __construct(float $side){$this->side = $side;}
	public function getSide(): float {return $this->side;}

	public function setSide(float $side): void {$this->side = $side;}

	public abstract function area(): float;

}
