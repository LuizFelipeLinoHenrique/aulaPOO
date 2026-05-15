<?php

class Pessoa
{

    private $nome;
    private $idade;

    public function __construct($nomePessoa, $idadePessoa)
    {
        $this->nome = $nomePessoa;
        $this->idade = $idadePessoa;
    }

    public function apresentacao()
    {
        echo "Nome: " . $this->nome . "<br>Idade: " . $this->idade;
    }
}
