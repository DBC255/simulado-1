<?php

namespace App\Livewire\Produtos;

use App\Models\produto;
use Livewire\Component;

class ProdutosIndex extends Component
{
    public function render()
    {
        $produtos = produto::all();
        return view('livewire.produtos.produtos-index', compact('produtos'));
    }
}
