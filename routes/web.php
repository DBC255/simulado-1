<?php

use App\Livewire\Produtos\ProdutosCreate;
use App\Livewire\Produtos\ProdutosIndex;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/produto/cadastrar', ProdutosCreate::class)->name('produto.cadastrar');
Route::get('produtos/mostrar', ProdutosIndex::class)->name('produto.index');