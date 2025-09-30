<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    //
    protected $table = 'categorias';
    protected $guarded = [];


    //relaciones
    //1 a 1 con tipo
    public function tipo()
    {
        return $this->belongsTo(Tipo::class, 'tipo_id');
    }

    //1 a n con categorias
    public function categorias_hijos()
    {
        return $this->hasMany(Categoria::class, 'categoria_id');
    }

    public function productos()
    {
        return $this->hasMany(Producto::class, 'categoria_id');
    }
}
