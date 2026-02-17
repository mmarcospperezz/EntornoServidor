<?php

require_once 'Employee.php';

class Manager extends Employee
{
    private int $seniority; // Años trabajados

    public function __construct(string $name, string $surname, float $salary, int $seniority)
    {
        parent::__construct($name, $surname, $salary);
        $this->seniority = $seniority;
    }

    public function getSeniority(): int
    {
        return $this->seniority;
    }

    public function setSeniority(int $seniority): void
    {
        $this->seniority = $seniority;
    }

    public function calculateSalary(): float
    {
        $taxes = $this->calculateTaxes();
        $seniorityBonus = $this->seniority * 50;
        return $this->salary - $taxes + $seniorityBonus;
    }

    public function __toString(): string
    {
        $baseString = parent::__toString();
        return $baseString . " | Seniority: {$this->seniority} years | Seniority Bonus: " . number_format($this->seniority * 50, 2) . "€";
    }
}