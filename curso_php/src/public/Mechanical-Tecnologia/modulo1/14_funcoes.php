<?php
declare (strict_types=1);
/*
		O verdadeiro poder do PHP vem através das suas funções

		Funções embutidas do PHP
		==========================
		O PHP tem mais de 1000 funções internas que podem ser chamadas diretamente, de dentro de um script, para realizar uma tarefa específica.

		Funções definidas pelo usuário PHP
		===================================
		Além das funções internas do PHP, é possível criar suas próprias funções.

		*Uma função é um bloco de instruções que pode ser usado repetidamente em um programa.
		*Uma função não será executada automaticamente quando uma página for carregada.
		*Uma função será executada por uma chamada para a função.

		Criar uma função definida pelo utilizador no PHP

		Sintaxe
		========
		function nomeDaFuncao(){
			codigo a ser executado
		}

		Note: Um nome de função deve começar com uma letra ou um sublinhado. Os nomes das funções NÃO diferenciam maiúsculas de minúsculas.
	
	*/

function escreverMsg(){
    echo "Aprenda a fazer do jeito certo";
}

escreverMsg();

/*
		As informações podem ser passadas para funções por meio de argumentos. Um argumento é como uma variável.

		Os argumentos são especificados após o nome da função, dentro dos parênteses. Você pode adicionar quantos argumentos quiser, basta separá-los com uma vírgula.

		O exemplo a seguir tem uma função com um argumento ($fname). Quando a função familyName() é chamada, também passamos um nome (por exemplo, Jani), e o nome é usado dentro da função, que gera vários nomes diferentes, mas um sobrenome igual:
*/


echo "<br>";

function nomeFamilia($fnome){
    echo strtolower($fnome)."@gmail.com<br>";
}

nomeFamilia("ANSELMO");
nomeFamilia("Bless");
nomeFamilia("Clark");
nomeFamilia("Osvaldo");
nomeFamilia("Mingos");

function nomeFamiliaAno($fname, $ano){
    echo "$fname comeca a estudar em $ano <br>";
}

echo "<hr>";

nomeFamiliaAno("Anselmo", 2024);
nomeFamiliaAno("Bless", 2024);
nomeFamiliaAno("Clark", 2024);
nomeFamiliaAno("Osvaldo", 2024);
nomeFamiliaAno("Mingos", 2024);

// O PHP eh um lingugem de baixo tipagem

function adicionarNumero(int $a, int $b){
    return $a + $b;
}

echo adicionarNumero(20, 10);

echo "<hr>";

// PHP Argumento com valor padrao
function modificarAltura(int $minAltura = 50){
    echo "A Altura eh: $minAltura <br>";
}

modificarAltura();
modificarAltura(500);
modificarAltura(200);
modificarAltura(100);
modificarAltura();

?>
