<?php

require "models/produto.php";

class ProdutoController {

    public function mostrar() {
        $produto = new Produto("Mouse", 100);
        require "views/produto.php";
    }
}