<?php

class User{
   public function __construct(
    private string $name,
    private string $password,
    private int $id = -1
    )
   {}

   public function __tostring(){
    return "ID:$this->id 
    - Name:$this->name";
   }

   public function getName(): string{
    return $this->name;
   }
   public function getPassword(): string{
    return $this->password;
   }

   public function getId(): int{
    return $this->id;
   }

   public function setId(int $id): void{
    $this->id = $id;
   }
}