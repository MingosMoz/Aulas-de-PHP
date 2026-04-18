<?php

namespace App; // Define o namespace da classe, usado para organização e autoload via Composer

// Classe ToasterPro estende a funcionalidade da classe Toaster
class ToasterPro extends Toaster
{
    // Redefine a capacidade da torradeira para 4 fatias
    public int $size = 4;

    // Método adicional para torrar fatias no modo "bagel"
    public function toastBagel()
    {
        // Itera sobre cada fatia e exibe uma mensagem personalizada
        foreach ($this->slices as $i => $slice) {
            echo ($i + 1) . ': Toasting ' . $slice . ' with bagel' . PHP_EOL;
        }
    }
}