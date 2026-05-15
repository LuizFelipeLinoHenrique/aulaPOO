<?php

class ContaBancaria
{

    private $titular;
    private $saldo;

    public function __construct($titularConta, $saldoInicial = 0)
    {
        $this->titular = $titularConta;
        $this->saldo = $saldoInicial;
    }

    public function depositar($valorDeposito)
    {
        if ($valorDeposito <= 0) {
            echo "Não é possível depositar valores negativos<br>";
            return;
        }

        $this->saldo += $valorDeposito;
        $this->mostrarSaldo();
        echo "Não é possível realizar depósitos com valores negativos<br>   ";
        return;
    }

    public function sacar($valorSaque)
    {

        if ($valorSaque <= 0) {
            echo "Não é possível sacar valores negativos<br>";
            return;
        }
        if ($valorSaque > $this->saldo) {
            echo "Valor indisponível na conta<br>Valor disponível para saque: ".$this->saldo;
            return;
        }

        $this->saldo -= $valorSaque;
        $this->mostrarSaldo();
    }

    public function mudarSaldo($valor)
    {
        $this->saldo = $valor;
        $this->mostrarSaldo();
    }

    public function mostrarSaldo()
    {
        echo "Saldo atual: " . $this->saldo . "<br>";
    }
}
