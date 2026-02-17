<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/CoreDB.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/Figurine.php';

class FigurineDAO {
    private mysqli $conn;

    public function __construct() {
        $this->conn = CoreDB::getConnection();
    }

    // Guardar una figurine (insertar si es nueva, actualizar si existe)
    public function save(Figurine $figurine): bool {
        if ($figurine->getId() == 0) {
            // Insertar nueva figurine
            $stmt = $this->conn->prepare("INSERT INTO figurines (name, price, stock, description, material, dimensions, series) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $name = $figurine->getName();
            $price = $figurine->getPrice();
            $stock = $figurine->getStock();
            $description = $figurine->getDescription();
            $material = $figurine->getMaterial();
            $dimensions = $figurine->getDimensions();
            $series = $figurine->getSeries();
            $stmt->bind_param("sdsssss", $name, $price, $stock, $description, $material, $dimensions, $series);
        } else {
            // Actualizar figurine existente
            $stmt = $this->conn->prepare("UPDATE figurines SET name = ?, price = ?, stock = ?, description = ?, material = ?, dimensions = ?, series = ? WHERE id = ?");
            $name = $figurine->getName();
            $price = $figurine->getPrice();
            $stock = $figurine->getStock();
            $description = $figurine->getDescription();
            $material = $figurine->getMaterial();
            $dimensions = $figurine->getDimensions();
            $series = $figurine->getSeries();
            $id = $figurine->getId();
            $stmt->bind_param("sdsssssi", $name, $price, $stock, $description, $material, $dimensions, $series, $id);
        }
        $result = $stmt->execute();
        if ($result && $figurine->getId() == 0) {
            $figurine->setId($this->conn->insert_id);
        }
        $stmt->close();
        return $result;
    }

    // Leer figurine por ID
    public function findById(int $id): ?Figurine {
        $stmt = $this->conn->prepare("SELECT id, name, price, stock, description, material, dimensions, series FROM figurines WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $figurine = new Figurine($row['name'], $row['price'], $row['stock'], $row['description'], $row['material'], $row['dimensions'], $row['series']);
            $figurine->setId($row['id']);
            $stmt->close();
            return $figurine;
        }
        $stmt->close();
        return null;
    }

    // Actualizar figurine
    public function update(Figurine $figurine): bool {
        return $this->save($figurine); // Reutilizar save
    }

    // Eliminar figurine por ID
    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM figurines WHERE id = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Obtener todas las figurines
    public function findAll(): array {
        $result = $this->conn->query("SELECT id, name, price, stock, description, material, dimensions, series FROM figurines");
        $figurines = [];
        while ($row = $result->fetch_assoc()) {
            $figurine = new Figurine($row['name'], $row['price'], $row['stock'], $row['description'], $row['material'], $row['dimensions'], $row['series']);
            $figurine->setId($row['id']);
            $figurines[] = $figurine;
        }
        return $figurines;
    }

    public function __destruct() {
        $this->conn->close();
    }
}
?>
