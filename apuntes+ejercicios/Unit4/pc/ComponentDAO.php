<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/pc/Component.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/pc/CoreDB.php";
class ComponentDAO
{
	public static function create(Component $component, $pc_id = null): int
	{
		$conn = CoreDB::getConnection();
		/*$sql = "INSERT into components (name,brand, model) values (
				\"{$component->getName()}\",
				\"{$component->getBrand()}\",
				\"{$component->getModel()}\")";
		$conn->query($sql);
		//El id se tiene que actualizar en el objeto
		$id = $conn->insert_id;
		$component->setId($id);
		$conn->close();
		return $id;*/
		//Lo voy a cambiar para usar sentencias preparadas
		$sql = "INSERT into components (name, brand, model, pc_id) values (?,?,?,?)";
		$ps = $conn->prepare($sql);
		//Hago binding(asignar valores a los ?)
		$name = $component->getName();
		$brand = $component->getBrand();
		$model = $component->getModel();
		//$id = $pc_id; //No es necesario
		$ps->bind_param("sssi", $name, $brand, $model, $pc_id);
		//Ejecuto la sentencia
		$ps->execute();
		$id = $ps->insert_id;
		$component->setId($id);
		//Cierro conexion
		$conn->close();
		//Devuelvo id
		return $id;
	}

	public static function read(int $id): ?Component
	{
		$conn = CoreDB::getConnection();
		$sql = "SELECT * from components where id = $id";
		//$id = "0, delete from components where 1 = 1";
		//select * from components where id=0; delete * from componentes where 1 = 1;
		$result = $conn->query($sql);
		$conn->close();
		if (($row = $result->fetch_assoc()) != null) {
			return new Component(
				$row["name"],
				$row["brand"],
				$row["model"],
				$row["id"]
			);
		}
		return null;
	}

	public static function update(Component $component): bool
	{
		$conn = CoreDB::getConnection();
		$sql = "UPDATE components set
				name = \"{$component->getName()}\",
				brand = \"{$component->getBrand()}\",
				model = \"{$component->getModel()}\"
				where id = 1component->getId()}";

		// "UPDATE components set name="ram" brand="gte" model="tt3" where id=8";
		//echo "$sql";
		$conn->query($sql);
		$num = $conn->affected_rows;
		$conn->close();
		//Si he actualizado alguna(el numero de filas afectadas es > 0) devuelvo true
		/*if ($num > 0) {
			return true;
		}
			return false;
		*/
		return ($num > 0);

	}

	public static function delete(int $id): Component
	{
		$component = ComponentDAO::read($id);
		$conn = CoreDB::getConnection();
		$sql = "DELETE from components where id = $id";
		$conn->query($sql); //Lo elimina
		$conn->close();
		return $component;
	}

	public static function readAll(): array{
		$arr = [];
		$conn = CoreDB::getConnection();
		$sql = "SELECT * from components";
		$result = $conn->query($sql);
		while(($row = $result->fetch_assoc()) != null){
			$arr[] = new Component(
				$row["name"],
				$row["brand"],
				$row["model"],
				$row["id"]
			);
		}
		$conn->close();
		return $arr;
	}

	public static function readByPcId($id){
		$components = array();
        $conn = CoreDB::getConnection();
        $sql = "SELECT * from components where pc_id = ?";
        //preparo statment
        $ps = $conn->prepare($sql);

        //bind
        $ps->bind_param("s", $id);

        //lanzo
        $ps->execute();

        //obtengo resultados
        $result = $ps->get_result();
        while (($row = $result->fetch_assoc()) != null) {
            $components[] = new Component($row["name"], $row["brand"], $row["model"], $row["id"]);
        }
        $conn->close();
        return $components;
	}
}