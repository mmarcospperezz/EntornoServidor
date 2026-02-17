<?php
class Component{
function __construct(
    private string $name,
    private string $brand,
    private string $model,
    private int $id = -1
){}

public function __tostring(){
    return "ID:$this->id 
    - Name:$this->name 
    - Brand:$this->brand 
    - Model:$this->model";
}

    public function getName(): string{
        return $this->name;
    }

    public function setName(string $name): void{
        $this->name = $name;
    }

    public function getBrand(): string{
        return $this->brand;
    }

    public function setBrand(string $brand): void{
        $this->brand = $brand;
    }

    public function getModel(): string{
        return $this->model;
    }

    public function setModel(string $model): void{
        $this->model = $model;
    }

    public function getId(): int{
        return $this->id;
    }

    public function setId(int $id): void{
        $this->id = $id;
    }

    public function _toString(): string{
        return "Component (id: $this->id, name: $this->name, brand: $this->brand, model: $this->model)";
    }

public static function create(Component $c, $connection):int{
    $sql = "INSERT INTO components(name, brand, model) 
    VALUES (\"$c->name\", \"$c->brand\", \"$c->model\");";
    $connection->query($sql);
    
    $id = $connection->insert_id;
    return $id;
}

public static function read(int $id, mysqli $connection):?Component{
    $sql = "SELECT * FROM components WHERE id = $id;";
    $result = $connection->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return new Component(
            $row['name'],
            $row['brand'],
            $row['model'],
            $row['id']
        );
    }
    return null;
}

public static function update(Component $c, mysqli $connection):bool{
    $sql = "UPDATE components SET name = \"$c->name\", brand = \"$c->brand\", model = \"$c->model\" WHERE id = $c->id;";
    $result = $connection->query($sql);
    return $result && $connection->affected_rows > 0;
}

public static function delete(int $id, mysqli $connection):Component{
    //Devuelve el Component eliminado, o null si no existia un componente con ese id
    $sql = "SELECT * FROM components WHERE id = $id;";
    $result = $connection->query($sql);
    
    $component = null;
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $component = new Component(
            $row['name'],
            $row['brand'],
            $row['model'],
            $row['id']
        );
        
        $sqlDelete = "DELETE FROM components WHERE id = $id;";
        $connection->query($sqlDelete);
    }
    return $component;
}

public static function readAll(mysqli $connection):array{
    $sql = "SELECT * FROM components;";
    $result = $connection->query($sql);
    $components = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $components[] = new Component(
                $row['name'],
                $row['brand'],
                $row['model'],
                $row['id']
            );
        }
    }
    return $components;
}


}