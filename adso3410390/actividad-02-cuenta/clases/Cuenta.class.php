<?php

class Cuenta
{
    private $numero;
    private $titular;
    private $saldo;
    private $tipo;

    public function __construct($numero, $titular, $saldo, $tipo)
    {
        $this->numero = trim((string) $numero);
        $this->titular = trim((string) $titular);
        $this->saldo = (float) $saldo;
        $this->tipo = trim((string) $tipo);
    }

    public function ingresar($valor)
    {
        if (!$this->montoValido($valor)) return false;
        $this->saldo += (float) $valor;
        return true;
    }

    public function retirar($valor)
    {
        if (!$this->montoValido($valor) || (float) $valor > $this->saldo) return false;
        $this->saldo -= (float) $valor;
        return true;
    }

    public function pagarFactura($valor)
    {
        return $this->retirar($valor);
    }

    public function transferir(Cuenta $destino, $valor)
    {
        if ($destino === $this || !$this->montoValido($valor) || (float) $valor > $this->saldo) return false;
        $this->saldo -= (float) $valor;
        $destino->saldo += (float) $valor;
        return true;
    }

    private function montoValido($valor)
    {
        return is_numeric($valor) && (float) $valor > 0;
    }

    public function getNumero() { return $this->numero; }
    public function getTitular() { return $this->titular; }
    public function getSaldo() { return $this->saldo; }
    public function getTipo() { return $this->tipo; }
}
