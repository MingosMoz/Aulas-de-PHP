<?php

require 'classes/Produto.php';
require 'models/Produto.php';

use classes\Produto as productModel;
use models\Produto as productictClass;

$produto = new productModel();
$produto->mostrarDetalhes();


echo "<br>";

$produto2 = new productictClass();
$produto->mostrarDetalhes();