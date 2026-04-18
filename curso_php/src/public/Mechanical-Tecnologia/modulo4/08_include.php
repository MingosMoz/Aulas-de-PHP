<?php
/* PHP include e require
É possível inserir o conteúdo de um arquivo PHP em outro arquivo PHP (antes que o servidor o execute), com a instrução include ou require.

*As instruções include e require são idênticas, exceto em caso de falha:

require - produzirá um erro fatal (E_COMPILE_ERROR) e interromperá o script
include - produzirá apenas um aviso (E_WARNING) e o script continuará

*SINTAXE
====================

include 'filename';
include_once 'filename';

or

require 'filename';
require_once 'filename';

*/

include 'layout/header.php';

require 'layout/footer.php';



?>