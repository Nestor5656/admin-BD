<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    protected $table = 'marcas';
    protected $guarded = [];
    //
    public function productos()
    {
        return $this->belongsToMany(
            Producto::class,
            'proveedores_productos',
            'marca_id',
            'producto_id'
        );
    }
}
