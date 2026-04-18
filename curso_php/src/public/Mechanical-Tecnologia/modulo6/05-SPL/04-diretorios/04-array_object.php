<?php
$dados = ['slamão', 'tilápia', 'sardinha', 'badejo', 'pescada', 'dourado','corvina', 'cavala', 'bagre'];

$objarray = new ArrayObject($dados);

$objarray->append('bacalhau');

print $objarray->offsetGet(2).'<br>';
$objarray->offsetSet(2, 'linguado');
$objarray->offsetUnset(4);
print $objarray->count().'<br>';

if($objarray->offsetExists(5))
{
    print 'Posição 5 encontrada <br>';
}else{
    print 'Posição 5 não encontrada <br>';
}

foreach($objarray as $key => $item)
{
    print 'Key: '.$key.' Item: '.$item. '<br>';
}

print $objarray->serialize();