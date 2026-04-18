<?php

$path = '/xampp/htdocs/curso_php/modulo6';

foreach(new RecursiveTreeIterator(new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS)) AS $item)
{
    print (string)$item . '<br>';
}