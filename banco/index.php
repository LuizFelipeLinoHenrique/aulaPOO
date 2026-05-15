<?php

require "contaBancaria.php";

$contaLuiz = new ContaBancaria("Luiz", 1000);

$contaLuiz->depositar(500);
$contaLuiz->sacar(1000);
$contaLuiz->mudarSaldo(9999);
$contaLuiz->depositar(-1000);

$contaLuiz->sacar(-1000);
$contaLuiz->sacar(5445442445514);