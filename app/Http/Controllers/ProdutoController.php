<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function lista() {
        return '<h1>Lista de Produtos</h1>';
    }
}
