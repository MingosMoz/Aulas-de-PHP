<?php

namespace App; // Define o namespace da classe, útil para organização e autoload via Composer

// Classe Toaster representa uma torradeira simples
class Toaster
{
    // Propriedade que armazena as fatias de pão
    public array $slices = [];

    // Capacidade máxima da torradeira
    public int $size = 2;

    // Método para adicionar uma fatia à torradeira
    public function addSlice(string $slice): void
    {
        // Verifica se ainda há espaço antes de adicionar
        if (count($this->slices) < $this->size) {
            $this->slices[] = $slice;
        }
    }

    // Método para torrar as fatias adicionadas
    public function toast()
    {
        // Itera sobre cada fatia e exibe uma mensagem de torra
        foreach ($this->slices as $i => $slice) {
            echo ($i + 1) . ': Toasting ' . $slice . PHP_EOL;
        }
    }
}