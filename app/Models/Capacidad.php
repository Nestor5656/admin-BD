<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capacidad extends Model
{
    protected $table = 'capacidades';
    protected $guarded = [];

    public function productos()
    {
        return $this->hasMany(Producto::class, 'capacidade_id');
    }
}
