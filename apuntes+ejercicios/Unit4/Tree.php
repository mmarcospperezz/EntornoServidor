<?php

class Tree
{
    function __construct(
        private float $price,
        private float $height,
        private string $material,
        private int $id = -1,
    ) {
    }

    static function insert(Tree $tree, $connection): int
    {
        $sql = "INSERT INTO trees(price, height, material) 
        VALUES (\"$tree->price\", \"$tree->height\", \"$tree->material\");";
        $connection->query($sql);

        $id = $connection->insert_id;
        //$filas = $connection->affected_rows;
        //asigno el id en cuanto lo se
        //(cuando lo inserto en ka bd)
        $tree->id = $id;
        return $id;

    }

    public function __tostring(): string
    {
        return "Tree (
        id: $this->id, 
        price: $this->price, 
        height: $this->height, 
        material: $this->material
        )";
    }

    static function select($id, $connection): ?Tree
    {
        $sql = "SELECT * FROM trees WHERE id = $id;";
        $rows = $connection->query($sql);

        if ($rows->num_rows > 0) {
            $row = $rows->fetch_assoc();
            return new Tree(
                $row['price'],
                $row['height'],
                $row['material'],
                $row['id']
            );
        } else {
            return null;
        }
    }

    static function delete($id, $connection): bool
    {
        $sql = "DELETE FROM trees WHERE id = $id;";
        $connection->query($sql);
        $rows = $connection->affected_rows;
        if ($rows > 0) {
            return true;
        }
        return false;
    }

    static function selectAll($connection): array
    {
        $sql = "SELECT * FROM trees;";
        $rows = $connection->query($sql);
        $trees = [];

            while (($row = $rows->fetch_assoc()) != null) {
                $trees[] = new Tree(
                    $row['price'],
                    $row['height'],
                    $row['material'],
                    $row['id']
                );
            }
        
        return $trees;
    }

}