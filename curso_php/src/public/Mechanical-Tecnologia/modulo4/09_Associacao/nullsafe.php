<?php
declare(strict_types=1);


    class Estado{
        private string $nome;

        public function __construct(string $nome){
            $this->nome = $nome;
        }

        public function getNome(): string {
            return $this->nome;
        }

      
        
    }

    class Cidade{
        
        private string $nome;
        private ?Estado $estado;

        public function __construct(string $nome, Estado $estado = null)
        {
             $this->nome = $nome;
             $this->estado = $estado;
        }

          public function getEstado(){
            return $this->estado;
        }
    }

    // $rs = new Estado('RS');
    // $cid = new Cidade('Lajeado', $rs);
    
    // print $cid->getEstado()->getNome();

    // $cid = new Cidade('lajeado');

    // if($cid->getEstado() instanceof Estado){
    // print $cid->getEstado()->getNome();
    // }

    // $cid = new Cidade('Lajeado');
    // print $cid->getEstado()?->getNome();


?>