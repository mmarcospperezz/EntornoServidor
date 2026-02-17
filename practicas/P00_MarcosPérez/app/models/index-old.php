<?php
require_once "User.php";
require_once "Product.php";
require_once "ComicBook.php";
require_once "Clothing.php";
require_once "Figurine.php";
require_once "OrderLine.php";
require_once "Order.php";

echo "<h1>Prueba de Clases de la Tienda Online</h1>";
echo "<hr>";

echo "<h2>👤 Prueba de la Clase User</h2>";
$user = new User(1, "NeoMatrix", "neo@matrix.com", "mysecretpassword");
echo "Usuario Creado: **" . $user->getUsername() . "**<br>";

$randomPass = $user->generateRandomPassword();
echo "Contraseña Aleatoria Generada: **" . $randomPass . "**<br>";
echo "<hr>";

echo "<h2>📦 Prueba de Clases de Productos</h2>";

$comic = new ComicBook(
    "Watchmen", 
    18.95, 
    50, 
    "Obra maestra del cómic.", 
    "978-8417711928", 
    "Alan Moore", 
    448
);

$tshirt = new Clothing(
    "Camiseta Logo Bat", 
    25.00, 
    100, 
    "Camiseta de algodón con logo de Batman.", 
    "L", 
    "Negro"
);
$tshirt->addMaterial("Algodón");
$tshirt->addMaterial("Poliéster");

$figure = new Figurine(
    "Funko Pop! Superman", 
    12.99, 
    30, 
    "Figura de vinilo de Superman.", 
    "Vinilo", 
    "10x6x6 cm", 
    "DC Comics"
);

echo "<h3>📚 ComicBook: " . $comic->getName() . "</h3>";
$comicVAT = $comic->calculateVAT();
$comicFinalPrice = $comic->calculateFinalPrice();
echo $comic . "<br>";
echo "Precio base: " . number_format($comic->getPrice(), 2) . "€ | IVA (4%): " . number_format($comicVAT, 2) . "€ | Precio Final: **" . number_format($comicFinalPrice, 2) . "€**<br>";

echo "<h3>👕 Clothing: " . $tshirt->getName() . "</h3>";
$tshirtVAT = $tshirt->calculateVAT();
$tshirtFinalPrice = $tshirt->calculateFinalPrice();
echo $tshirt . "<br>";
echo "Talla: " . $tshirt->getSize() . ", Color: " . $tshirt->getColor() . ", Materiales: " . implode(", ", $tshirt->getMaterials()) . "<br>";
echo "Precio base: " . number_format($tshirt->getPrice(), 2) . "€ | IVA (21%): " . number_format($tshirtVAT, 2) . "€ | Precio Final: **" . number_format($tshirtFinalPrice, 2) . "€**<br>";

$tshirt->updateStock(-5); 
echo "Stock de Camiseta actualizado (simulación de venta de 5 unidades): **" . $tshirt->getStock() . "**<br>";

echo "<h3>🦸 Figurine: " . $figure->getName() . "</h3>";
$figureVAT = $figure->calculateVAT();
$figureFinalPrice = $figure->calculateFinalPrice();
echo $figure . "<br>";
echo "Material: " . $figure->getMaterial() . ", Dimensiones: " . $figure->getDimensions() . ", Serie: " . $figure->getSeries() . "<br>";
echo "Precio base: " . number_format($figure->getPrice(), 2) . "€ | IVA (21%): " . number_format($figureVAT, 2) . "€ | Precio Final: **" . number_format($figureFinalPrice, 2) . "€**<br>";

echo "<hr>";

echo "<h2>🛒 Prueba de Clases Order y OrderLine</h2>";

$order = new Order(101, $user->getId());
$order->setUser($user);

echo "Orden Creada: Orden ID **" . $order->getId() . "** para " . $order->getUser()->getUsername() . "<br>";

$order->addProduct($comic, 1);
$order->addProduct($tshirt, 2);
$order->addProduct($figure, 3);

echo "<h3>Productos Añadidos:</h3>";
foreach ($order->getItems() as $line) {
    /** @var OrderLine $line */
    $lineTotal = $line->calculateLineTotal();
    echo "- " . $line->getQuantity() . "x " . $line->getProduct()->getName() . " (" . number_format($line->getProduct()->calculateFinalPrice(), 2) . "€ c/u) = **" . number_format($lineTotal, 2) . "€**<br>";
}

$totalAmount = $order->calculateTotalAmount();
echo "<br>";
echo $order . "<br>";
echo "Detalle del Total: **" . number_format($totalAmount, 2) . "€**<br>";

echo "<h3>Eliminando un producto (Funko Pop! Superman)...</h3>";
$order->removeProduct($figure);

$newTotalAmount = $order->calculateTotalAmount();
echo $order . " (Después de eliminar)<br>";
echo "Nuevo Total: **" . number_format($newTotalAmount, 2) . "€**<br>";
echo "<hr>";
?>