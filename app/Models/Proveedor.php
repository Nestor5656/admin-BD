<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    protected $guarded = [];
    //relaciones
    public function proveedores_productos()
    {
        return $this->hasMany(ProveedorProducto::class, 'proveedore_id');
    }
}
