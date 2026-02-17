<?php
require_once './clases/Empleade.php';
require_once './clases/Payslip.php'; 
require_once './clases/Employee.php';
require_once './clases/Manager.php';

echo "<h1>Ejercicios Unidad 2 POO</h1>";
echo "<h2>1. Clase Empleade</h2>";

$empleade1 = new Empleade("Ana", "Gómez Pérez", 25000.00);
$empleade1->anadirTelefono("600111222");
$empleade1->anadirTelefono("913334444");

$empleade2 = new Empleade("Luis", "Martínez Soler"); 
$empleade2->anadirTelefono("699888777");

$empleade3 = new Empleade("Carla", "Ruiz Cano", 70000.00);

echo "<h3>Empleade 1 (25.000€)</h3>";
echo "<p><strong>Empleado</strong> " . $empleade1 . "</p>";
echo "<p>Nombre Completo:<strong>" . $empleade1->getNombreCompleto() . "</strong></p>";
echo "<p>Impuestos:<strong>" . number_format($empleade1->pagarImpuestos(), 2) . "€</strong></p>";
echo "<p>Teléfonos:<strong>" . $empleade1->listarTelefonos() . "</strong></p>";
echo $empleade1->toHtml();

$empleade1->vaciarTelefonos();
echo "<p>Teléfonos después de vaciar: <strong>" . $empleade1->listarTelefonos() . "</strong></p>";

echo "<h3>Empleade 2 (Sueldo -1)</h3>";
echo "<p><strong>Empleado</strong> " . $empleade2 . "</p>";
echo "<p>Impuestos:<strong>" . $empleade2->pagarImpuestos() . "</strong></p>";

echo "<h3>Empleade 3 (70.000€)</h3>";
echo "<p>Impuestos:<strong>" . number_format($empleade3->pagarImpuestos(), 2) . "€</strong></p>";

echo "<hr>";

echo "<h2>2. Clases Employee y Manager (Herencia e Interfaz)</h2>";
class NormalEmployee extends Employee {
    public function calculateSalary(): float {
        return $this->salary - $this->calculateTaxes();
    }
}

$normalEmployee = new NormalEmployee("John", "Doe Smith", 30000.00);
$normalEmployee->addTelephone("555-1234");
$normalEmployee->addTelephone("555-4321");

$manager = new Manager("Alice", "Wonderland Jones", 65000.00, 5);

echo "<h3>Employee (John Doe)</h3>";
echo "<p><strong>Employee:</strong> " . $normalEmployee . "</p>";
echo "<p>Salary:<strong>" . number_format($normalEmployee->calculateSalary(), 2) . "€</strong></p>";
echo "<p>Payslip:<strong>" . $normalEmployee->createPayslip($normalEmployee) . "</strong></p>";

echo "<h3>Manager (Alice Wonderland)</h3>";
echo "<p><strong>Manager:</strong> " . $manager . "</p>";
echo "<p>Salary:<strong>" . number_format($manager->calculateSalary(), 2) . "€</strong></p>";
echo "<p>Payslip:<strong>" . $manager->createPayslip($manager) . "</strong></p>";

?>
</body>
</html>
