<?php

$dados = ['slamao', 'tilapia', 'sardinha', 'badejo', 'pescada', 'dourado', 'corvina', 'cavala', 'bagre'];

$objarray = new ArrayObject($dados);

$objarray->append('bacalhau');

print $objarray->offsetGet(2).'<br>';
$objarray->offsetSet(2, 'linguado');
$objarray->offsetUnset(4);
print $objarray->count().'<br>';

if($objarray->offsetExists(5))
{
    print 'Posicao 5 encontrada <br>';

}else{
    print 'Posicao 5 nao encontrada <br>';
}

foreach($objarray as $key => $item)
{
    print 'key:  ' . $key . 'Item: ' .$item. '<br>';
}

echo '<br>';

print $objarray->serialize();


