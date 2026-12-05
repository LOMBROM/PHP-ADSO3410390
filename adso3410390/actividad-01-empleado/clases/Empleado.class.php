<?php

class Empleado
{
    private $nombre;
    private $sueldo;
    private $email;
    private $fechaNacimiento;
    private $peso;
    private $altura;

    public function inicializar($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura)
    {
        $this->nombre = trim($nombre);
        $this->sueldo = (float) $sueldo;
        $this->email = trim($email);
        $this->fechaNacimiento = $fechaNacimiento;
        $this->peso = (float) $peso;
        $this->altura = (float) $altura;
    }

    public function imprimir()
    {
        $edad = $this->calcularEdad();
        $pagaImpuestos = $this->debePagarImpuestos($this->sueldo);
        $puedeVotar = $edad !== null && $edad >= 18;

        echo '<section class="resultado">';
        echo '<p class="eyebrow">Resultado del registro</p>';
        echo '<h2>' . htmlspecialchars($this->nombre, ENT_QUOTES, 'UTF-8') . '</h2>';
        echo '<dl class="datos">';
        $this->fila('Sueldo', '$' . number_format($this->sueldo, 0, ',', '.'));
        $this->fila('Correo electrónico', $this->email);
        $this->fila('Fecha de nacimiento', $this->fechaNacimiento);
        $this->fila('Peso', number_format($this->peso, 1, ',', '.') . ' kg');
        $this->fila('Altura', number_format($this->altura, 2, ',', '.') . ' m');
        $this->fila('Edad', $edad === null ? 'No disponible' : $edad . ' años');
        echo '</dl>';
        echo '<p class="aviso ' . ($pagaImpuestos ? 'alerta' : 'correcto') . '">'
            . ($pagaImpuestos ? 'Debe pagar impuestos: su sueldo supera $2.000.000.' : 'No debe pagar impuestos según el criterio del ejercicio.')
            . '</p>';
        echo '<p class="aviso ' . ($puedeVotar ? 'correcto' : 'alerta') . '">'
            . ($puedeVotar ? 'Puede votar por ser mayor de edad.' : 'No puede votar por ser menor de edad.')
            . '</p>';
        echo '</section>';
    }

    private function debePagarImpuestos($sueldo)
    {
        return $sueldo > 2000000;
    }

    private function calcularEdad()
    {
        try {
            $nacimiento = new DateTime($this->fechaNacimiento);
            return $nacimiento->diff(new DateTime('today'))->y;
        } catch (Exception $error) {
            return null;
        }
    }

    private function fila($etiqueta, $valor)
    {
        echo '<div><dt>' . htmlspecialchars($etiqueta, ENT_QUOTES, 'UTF-8') . '</dt><dd>'
            . htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8') . '</dd></div>';
    }
}
