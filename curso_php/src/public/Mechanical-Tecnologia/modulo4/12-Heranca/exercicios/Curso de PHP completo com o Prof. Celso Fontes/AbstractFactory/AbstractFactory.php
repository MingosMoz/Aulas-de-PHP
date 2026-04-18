<?php

/*Resumo do Padrão Abstract Factory
- Objetivo: Criar famílias de objetos relacionados sem especificar suas classes concretas.
- Benefício: Facilita a troca de implementações e garante consistência entre os produtos criados.
*/

interface ProdutoFamiliaA {
    public function fazerAlgoX();
}

class ProdutoConcretoA1 implements ProdutoFamiliaA {
    public function fazerAlgoX() {
        echo "ProdutoConcretoA1 fazendo algo X\n";
    }
}

class ProdutoConcretoA2 implements ProdutoFamiliaA {
    public function fazerAlgoX() {
        echo "ProdutoConcretoA2 fazendo algo X\n";
    }
}

interface ProdutoFamiliaB {
    public function fazerAlgoX();
}

class ProdutoConcretoB1 implements ProdutoFamiliaB {
    public function fazerAlgoX() {
        echo "ProdutoConcretoB1 fazendo algo X\n";
    }
}

class ProdutoConcretoB2 implements ProdutoFamiliaB {
    public function fazerAlgoX() {
        echo "ProdutoConcretoB2 fazendo algo X\n";
    }
}

abstract class AbstractFactory {
    abstract public function criarProdutoA(): ProdutoFamiliaA;
    abstract public function criarProdutoB(): ProdutoFamiliaB;
}

class FabricaConcreta1 extends AbstractFactory {
    public function criarProdutoA(): ProdutoFamiliaA {
        return new ProdutoConcretoA1();
    }

    public function criarProdutoB(): ProdutoFamiliaB {
        return new ProdutoConcretoB1();
    }
}

class FabricaConcreta2 extends AbstractFactory {
    public function criarProdutoA(): ProdutoFamiliaA {
        return new ProdutoConcretoA2();
    }

    public function criarProdutoB(): ProdutoFamiliaB {
        return new ProdutoConcretoB2();
    }
}

class Cliente {
    private AbstractFactory $factory;

    public function __construct(int $tipo) {
        switch ($tipo) {
            case 1:
                $this->factory = new FabricaConcreta1();
                break;
            case 2:
                $this->factory = new FabricaConcreta2();
                break;
            default:
                throw new InvalidArgumentException('Opção inválida');
        }
    }

    public function executar() {
        $produtoA = $this->factory->criarProdutoA();
        $produtoB = $this->factory->criarProdutoB();

        $produtoA->fazerAlgoX();
        $produtoB->fazerAlgoX();
    }
}

// Exemplo de uso:
$cliente = new Cliente(1);
$cliente->executar();