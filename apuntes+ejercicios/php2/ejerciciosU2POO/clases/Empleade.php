<?php

class Empleade
{
    private string $nombre;
    private string $apellidos;
    private float $sueldo;
    private array $telefonos = [];

    public function __construct(string $nombre, string $apellidos, float $sueldo = -1)
    {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->sueldo = $sueldo;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function getApellidos(): string
    {
        return $this->apellidos;
    }

    public function setApellidos(string $apellidos): void
    {
        $this->apellidos = $apellidos;
    }

    public function getSueldo(): float
    {
        return $this->sueldo;
    }

    public function setSueldo(float $sueldo): void
    {
        $this->sueldo = $sueldo;
    }

    public function getTelefonos(): array
    {
        return $this->telefonos;
    }

    public function setTelefonos(array $telefonos): void
    {
        $this->telefonos = $telefonos;
    }

    public function getNombreCompleto(): string
    {
        return $this->nombre . ' ' . $this->apellidos;
    }

    public function pagarImpuestos(): float
    {
        if ($this->sueldo == -1) {
            return -1;
        }

        $sueldo = $this->sueldo;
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

    public function anadirTelefono(string $telefono): void
    {
        $this->telefonos[] = $telefono;
    }

    public function listarTelefonos(): string
    {
        return implode(', ', $this->telefonos);
    }

    public function vaciarTelefonos(): void
    {
        $this->telefonos = [];
    }

    public function toHtml(): string
    {
        $html = '<p><strong>Empleade:</strong> ' . $this->getNombreCompleto() . 
                ', <strong>Sueldo Bruto:</strong> ' . number_format($this->sueldo, 2) . '€, ' .
                '<strong>Impuestos (IRPF):</strong> ' . number_format($this->pagarImpuestos(), 2) . '€</p>';
        
        if (!empty($this->telefonos)) {
            $html .= '<ul>';
            foreach ($this->telefonos as $tel) {
                $html .= '<li>' . $tel . '</li>';
            }
            $html .= '</ul>';
        } else {
             $html .= '<p>Sin teléfonos registrados.</p>';
        }

        return $html;
    }

    public function __toString(): string
    {
        $salario = $this->sueldo == -1 ? 'Sin especificar' : number_format($this->sueldo, 2) . '€';
        $impuestos = $this->sueldo == -1 ? 'N/A' : number_format($this->pagarImpuestos(), 2) . '€';
        $telefonos = empty($this->telefonos) ? 'Ninguno' : $this->listarTelefonos();
        
        return "Nombre Completo: {$this->getNombreCompleto()} | Sueldo Bruto: {$salario} | Impuestos: {$impuestos} | Teléfonos: {$telefonos}";
    }
}