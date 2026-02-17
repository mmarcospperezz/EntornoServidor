<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/geometry/Polygon.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/geometry/Paint.php';

class Square extends Polygon {
    public int $noStaticAtr = 0;
    public static int $staticAtr = 0;
    public function area(): float {
        return $this->getSide() ** 2;

    }
    public function __tostring(): string {
        return "<p>Estatico:" . Square::$staticAtr . 
        "- No estatico: " . $this->noStaticAtr . "</p>";
    }

    public static function areaCuadrado(float $lado): float {
        return $lado ** 2;
    }

    public function draw(): string {
        return "<p>Estoy dibujando un cuadrado</p>";
    }
}
