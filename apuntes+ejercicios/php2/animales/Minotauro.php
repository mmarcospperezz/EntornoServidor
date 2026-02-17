<?php
class Minotauro{
    //Atributos declarados dentro del constructor
    public function __construct(
        private string $name,
        private int $age = -1,
    ){}

    public function getName():string{
        return $this->name;
    }

    public function getAge():int{
        return $this->age;
    }

    public function setName(string $name):void{
        $this->name = $name;
    }

    public function setAge(int $age):void{
        $this->age = $age;
    }

    public function __toString():string{
        return "Minotauro: " . $this->name . ", Edad: " . $this->age;
    }
}