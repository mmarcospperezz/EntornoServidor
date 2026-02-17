<?php

require_once 'Payslip.php';

abstract class Employee implements Payslip
{
    protected string $name;
    protected string $surname;
    protected float $salary;
    protected array $telephones = [];

    public function __construct(string $name, string $surname, float $salary)
    {
        $this->name = $name;
        $this->surname = $surname;
        $this->salary = $salary;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSurname(): string
    {
        return $this->surname;
    }

    public function getSalary(): float
    {
        return $this->salary;
    }

    public function getTelephones(): array
    {
        return $this->telephones;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setSurname(string $surname): void
    {
        $this->surname = $surname;
    }

    public function setSalary(float $salary): void
    {
        $this->salary = $salary;
    }

    public function setTelephones(array $telephones): void
    {
        $this->telephones = $telephones;
    }

    public function getFullName(): string
    {
        return $this->name . ' ' . $this->surname;
    }

    public function addTelephone(string $telephone): void
    {
        $this->telephones[] = $telephone;
    }

    protected function calculateTaxes(): float
    {
        $sueldo = $this->salary;
        $impuestos = 0.0;
        $base = $sueldo;

        $limite1 = 12450;
        if ($base > 0) {
            $base_imponible = min($base, $limite1);
            $impuestos += $base_imponible * 0.19;
            $base -= $base_imponible;
        }

        $limite2 = 7750;
        if ($base > 0) {
            $base_imponible = min($base, $limite2);
            $impuestos += $base_imponible * 0.24;
            $base -= $base_imponible;
        }

        $limite3 = 15000;
        if ($base > 0) {
            $base_imponible = min($base, $limite3);
            $impuestos += $base_imponible * 0.30;
            $base -= $base_imponible;
        }

        $limite4 = 24800;
        if ($base > 0) {
            $base_imponible = min($base, $limite4);
            $impuestos += $base_imponible * 0.37;
            $base -= $base_imponible;
        }

        if ($base > 0) {
            $impuestos += $base * 0.45;
        }

        return round($impuestos, 2);
    }

   
    abstract public function calculateSalary(): float;

    public function createPayslip(Employee $employee): string
    {
        $fullName = $employee->getFullName();
        $grossSalary = number_format($employee->getSalary(), 2);
        $netSalary = number_format($employee->calculateSalary(), 2);
        
        return "Payslip of employee {$fullName}. Gross salary: {$grossSalary}. Net salary: {$netSalary}";
    }
    
    public function __toString(): string
    {
        $telefonos = empty($this->telephones) ? 'None' : implode(', ', $this->telephones);
        $netSalary = number_format($this->calculateSalary(), 2);
        
        return "Full Name: {$this->getFullName()} | Gross Salary: " . number_format($this->salary, 2) . " | Net Salary: {$netSalary} | Telephones: {$telefonos}";
    }
}