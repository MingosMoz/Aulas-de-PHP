<?php

$path = '/xampp/htdocs/curso_php/modulo6';

foreach(new RecursiveTreeIterator( new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS)) as $item)
{
    print (string) $item . '<br>';
}