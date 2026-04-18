<?php

require_once 'classes/OrcamentoInterface.php';
require_once 'classes/Orcamento.php';
require_once 'classes/Servico.php';
require_once 'classes/Produto.php';

$orc = new Orcamento;
$orc->adiciona( new Produto ('Maquina de cace', 10, 299), 1);
$orc->adiciona( new Produto ('Barbeador electrico', 10, 170), 1);
$orc->adiciona( new Produto ('Barra de chocolate', 10, 7), 3);

$orc->adiciona( new Servico('Concerto', 20), 1);
$orc->adiciona( new Servico('Manutencao', 30), 2);

print $orc->calculaTotal();
