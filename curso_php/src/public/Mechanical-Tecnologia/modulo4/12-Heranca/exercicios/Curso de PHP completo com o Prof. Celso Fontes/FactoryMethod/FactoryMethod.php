<?php

interface Produto {
    public function getNome(): string;
    public function setValor(float $valor);
    public function getValor(): float;
}

class SmartphoneImportado implements Produto {
    private float $valor;

    public function getNome(): string {
        return "Smartphone Importado XPTO";
    }

    public function setValor(float $valor) {
        $this->valor = $valor;
    }

    public function getValor(): float {
        return $this->valor;
    }
}

class Pacoteviagem implements Produto {
    private \DateTimeInterface $data;
    private float $valor;

    public function __construct(\DateTimeInterface $data) {
        $this->data = $data;
    }

    public function getNome(): string {
        return "Pacote de Viagem";
    }

    public function setValor(float $valor) {
        $this->valor = $valor;
    }

    public function getValor(): float {
        return $this->valor;
    }
}

abstract class ProdutoFactory {
    public abstract function criarProduto(float $valor): Produto;
}

class SmartphoneImportadoFactory extends ProdutoFactory {
    private const URI_API = 'https://api.exchangerate.host/latest?base=USD&symbols=MZN';

    public function criarProduto(float $valor): Produto {
        $cotacao_json = json_decode(file_get_contents(self::URI_API));
        $cotacao = $cotacao_json->rates->MZN ?? 63.5; // fallback

        $produto = new SmartphoneImportado();
        $produto->setValor($valor * $cotacao);

        return $produto;
    }
}

class PacoteViagemFactory extends ProdutoFactory {
    private const MESES_ALTA_TEMPORADA = ['01', '07', '12'];

    public function criarProduto(float $valor): Produto {
        $hoje = new \DateTimeImmutable();
        $produto = new Pacoteviagem($hoje);

        if (in_array($hoje->format('m'), self::MESES_ALTA_TEMPORADA)) {
            $produto->setValor($valor * 2);
        } else {
            $produto->setValor($valor);
        }

        return $produto;
    }
}

// Testes
echo '<pre>';
$factory1 = new SmartphoneImportadoFactory();
$produto1 = $factory1->criarProduto(100);
var_dump($produto1);
// echo $produto1->getNome() . " - Valor: " . $produto1->getValor() . "\n";
echo '</pre>';

echo '<pre>';
$factory2 = new PacoteViagemFactory();
$produto2 = $factory2->criarProduto(100);
var_dump($produto2);
// echo $produto2->getNome() . " - Valor: " . $produto2->getValor() . "\n";
echo '</pre>';