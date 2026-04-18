<?php

$dir = opendir('/xampp/htdocs/curso_php/modulo6');

while ($arquivo = readdir($dir)) {
    print $arquivo . '<br>';
}

closedir($dir);