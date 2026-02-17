<?php
class Phoenix
{
    private string $name;
    private int $age;

   public function __construct(string $name, int $age){$this->name = $name;$this->age = $age;}
	public function getName(): string {return $this->name;}

	public function getAge(): int {return $this->age;}

	public function setName(string $name): void {$this->name = $name;}

	public function setAge(int $age): void {$this->age = $age;}

	

    //Funcion happyBirthday que sume 1 año al animal y devuelva su edad final. Si tenia age -1, deuelve false.
    public function happyBirthday(): mixed
    {
        if ($this->age < 0) {
            return false;
        } else {
            $this->age++;
            return $this->age;
        }
    }
}