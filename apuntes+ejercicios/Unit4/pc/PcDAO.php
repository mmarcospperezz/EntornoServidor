<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/pc/CoreDB.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/pc/Component.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/pc/Pc.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/pc/ComponentDAO.php";
class PcDAO
{
    
    public static function create($pc): bool
    {
        $conn = CoreDB::getConnection();
        $sql = "INSERT into pcs (id, owner, brand, price)
            values(?, ?, ?, ?)";

        $ps = $conn->prepare($sql); /*prepared statement - sentencia preparada */

        /*operación de binding: asignar valores a cada ? (es decir, asignar valores
        donde faltan)*/
        $id = $pc->getId();
        $owner = $pc->getOwner();
        $brand = $pc->getBrand();
        $price = $pc->getPrice();
        $ps->bind_param("sssd", $id, $owner, $brand, $price);

        /* ejecuto la sentencia */
        try {
            $ret = $ps->execute();  /* aquí se guarda en la bd el ordenador */

            //Guardo los componentes en la bd:
            foreach ($pc->getComponents() as $component) {
                ComponentDAO::create($component, $id);
            }
        } catch (mysqli_sql_exception $e) {    //alternativa }catch(Exception $e){ 
            //return $e->getMessage();  //aquí devolvería el mensaje asociado a la excepción
            $conn->close();
            return false;
        }

        $conn->close();
        return $ret;
    }

    
    public static function read($id): ?Pc
    {
        $conn = CoreDB::getConnection();
        $sql = "SELECT * from pcs where id = ?";
        $ps = $conn->prepare($sql);
        $ps->bind_param("s", $id);
        $ps->execute();
        $result = $ps->get_result();
        //En result tengo el objeto mysqli_result con la información leída de la bd
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            //fetch_assoc convierte el primer resultado que hay en el mysqli_result en un array 
            // asociativo más fácil de manejar
            $pc = new Pc($id, $row["owner"], $row["brand"], $row["price"]);

            //Ahora tengo que leer los componentes donde su pc_id sea el de este pc:
            $pc->setComponents(ComponentDAO::readByPcId($id));
        } else {
            $pc = null;
        }
        $conn->close();
        return $pc;
    }

    public static function update($pc): bool
    {
        //todo
        return false;
    }

   
    public static function delete($id): ?Pc
    {
        //primero elimino componentes asociados (porque la FK está en components)
        //y luego elimino pc
        $pc = PcDAO::read($id);
        if ($pc == null) {
            return null;
        }

        $conn = CoreDB::getConnection();
        foreach ($pc->getComponents() as $c) {
            ComponentDAO::delete($c->getId());
        }

        $sql = "DELETE from pcs where id = ?";
        $ps = $conn->prepare($sql);
        $ps->bind_param("s", $id);
        $ps->execute();

        $conn->close();
        return $pc;
    }

    public static function readAll()
    {
        //todo
    }

    
    public static function readBetweenPrice($min, $max)
    {
        //todo
    }
}