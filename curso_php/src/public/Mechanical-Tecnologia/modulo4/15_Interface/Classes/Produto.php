<?php

	class Produto implements OrcamentoInterface {
		private $descricao;
		private $estoque;
		private $preco;
		private $fabricante;
		private $caracteristicas;

		public function __construct ($descricao, $estoque, $preco){
			$this->descricao = $descricao;
			$this->estoque = $estoque;
			$this->preco = $preco;
			$this->caracteristicas = [];
		}

		public function addCaracterisitcas ($nome, $valor) {
			$this->caracteristicas[] = new Caracteristica($nome, $valor);
		}
		public function getCaractiristicas (){
			return $this->caracteristicas;
		}

		public function getDescricao () {
				return $this->descricao;
		}
		public function setDescricao () {
			$this->descricao = $descricao;
		}
		public function setFabricante (Fabricante $fabricante) {
			$this->fabricante = $fabricante;
		}
		public function getFabricante () {
			return $this->fabricante;
		}


	}


?>