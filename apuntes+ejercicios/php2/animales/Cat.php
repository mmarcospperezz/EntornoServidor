<?php
class Cat{
    //Atributos
    private string $name;
    private string $color = "color not known";
    private $age; //no es necesario definir el tipo de dato

    //Constructor
    public function __construct(string $name, string $color, $age){
        $this->name = $name;
        $this->color = $color;
        $this->age = $age;
    }
    //getters y setters
    public function getName():string{
        return $this->name;
    }
    public function setName(string $name):void{
        $this->name = $name;
    }
    public function getColor():string{
        return $this->color;
    }
    public function setColor(string $color):void{
        $this->color = $color;
    }
    public function getAge(){
        return $this->age;
    }
    public function setAge($age):void{
        $this->age = $age;
    }
    //métodos
    public function meow():string{
        return "Miau! I'm ".$this->name.", a ".$this->color." cat of ".$this->age." years old.";
    }
}