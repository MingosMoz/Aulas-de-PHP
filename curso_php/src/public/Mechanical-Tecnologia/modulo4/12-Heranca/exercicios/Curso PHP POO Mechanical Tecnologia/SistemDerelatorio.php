<?php

abstract class Relatorio{

    protected $titulo;
    protected $dados;

    public function __construct($titulo, array $dados)
    {
        $this->titulo = $titulo;
        $this->dados = $dados;        
    }

    final public function gerar(){
        $this->cabecalho();
        $this->corpo();
        $this->rodape();
    }

    abstract protected function cabecalho();
    abstract protected function corpo();

    protected function rodape(){
        echo "Relatorio gerado em: ".date('d/m/Y H:i:s'). PHP_EOL;
    }
}

class RelatorioHTML extends Relatorio{
    protected function cabecalho()
    {
        echo "<!DOCTYPE html><html><head>title>{$this->titulo}</title></head><body>";
        echo "<h1>{$this->titulo}</h1><table border='1'><thead><tr>";

        if(!empty($this->dados)){
            foreach(array_keys($this->dados[0]) as $cabecalho){
                echo "<th>{$cabecalho}</th>";
            }
        }

        echo "</tr></thead><tbody>";
    }

    protected function corpo()
    {
        foreach($this->dados as $linha){
            echo "<tr>";
            foreach($linha as $valor)
            {
                echo "<td>{$valor}</td>";
            }
            echo "</tr>";
        }
     }
        protected function rodape()
        {
            echo "</tbody></table>";
            parent::rodape();
            echo "</body></html>";
        }

    }
        class RelatorioTexto extends Relatorio{
            protected function cabecalho()
            {
                echo strtoupper($this->titulo).PHP_EOL;
                echo str_repeat("=", strlen($this->titulo)).PHP_EOL;

                if(!empty($this->dados)){
                    foreach(array_keys($this->dados[0]) as $cabecalho){
                        echo str_pad($cabecalho, 15);
                    }

                    echo PHP_EOL . str_repeat("-", 15 * count($this->dados[0] ?? [])).PHP_EOL;
               
            }
        }

        protected function corpo(){
            foreach($this->dados as $linha){
                foreach($linha as $valor){
                    echo str_pad($valor, 15);
                }
                echo PHP_EOL;
            }
        }
   }

   class RelatorioJSON extends Relatorio{
    protected function cabecalho()
    // JSON nao tem cabecalho visual
    {
        
    }
        
        protected function corpo()
        {
            echo json_encode([
                'titulo' => $this->titulo,
                'dados' => $this->dados,
                'gerador_em' => date('d/m/Y H:i:S')
            ], JSON_PRETTY_PRINT);
        }

         protected function rodape(){
        // Ja incluido no corpo para JSON
    }
    
}

   // Teste 
   $dados = [
    ['id' => 1, 'nome' => 'Produto A', 'valor' => 100],
    ['id' => 2, 'nome' => 'Produto A', 'valor' => 200]
   ];

   $relatorios = [
        new RelatorioHTML("Relatorio de Produtos", $dados),
        new RelatorioTexto("Relatorio de Produtos", $dados),
        new RelatorioJSON("Relatorio de Produtos", $dados)
   ];

   foreach ($relatorios as $relatorio) {
    $relatorio->gerar();

    echo PHP_EOL . str_repeat('-', 50).PHP_EOL;
    # code...
   }