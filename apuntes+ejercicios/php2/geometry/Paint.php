<?php

interface Paint{
    //Atributos
    public const PI = 3.14;
    public  const maxSize = 100;
    //Constructres (no tiene)
    //Getters y Setters (no suele tener)
    //Metodos(siempre abstractos)
    public function draw(): string;
}