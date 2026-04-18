<?php

foreach(new DirectoryIterator('/xampp/htdocs/curso_php/modulo6') as $file)
{
    print (string) $file . '<br>';
    print 'Nome: '.$file->getFileName() . '<br>';
    print 'Extensão: '.$file->getExtension(). '<br>';
    print 'Tamanho: '.$file->getSize().'<br>';
    print '<br><br>';
}