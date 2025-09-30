<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class ConsultasController extends Controller
{
    public function categorias()
    {
        //select * from categorias
        //$categorias = Categoria::all();
        $listar = Categoria::get();

        //select * from categorias where id = 1;
        $listar = Categoria::where('id', 1)->get();
        //dd($categorias);
        //exit;
        return view('categorias.todas', compact('listar'));
    }
}
