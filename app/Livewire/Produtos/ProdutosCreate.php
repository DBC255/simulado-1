<?php

namespace App\Livewire\Produtos;

use App\Models\produto;
use Livewire\Component;

class ProdutosCreate extends Component
{
    public $nome;
    public $quantidade;
    public $materiais;

    public function store(){
        produto::create([
            'nome' => $this->nome,
            'quantidade' => $this->quantidade,
            'materiais' => $this->materiais
        ]);
    }

    public function render()
    {
        return view('livewire.produtos.produtos-create');
    }
}
