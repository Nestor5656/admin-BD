<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Articulo extends Model
{
    use HasFactory;

    protected $table = 'articulos';
    protected $primaryKey = 'codigo';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'codigo',
        'proveedores_producto_id',
        'fecha_vencimiento'
    ];

    protected $casts = [
        'fecha_vencimiento' => 'date'
    ];

    public function proveedorProducto()
    {
        return $this->belongsTo(ProveedoresProducto::class, 'proveedores_producto_id');
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class, 'articulo_codigo', 'codigo');
    }

    public function carritos()
    {
        return $this->hasMany(Carrito::class, 'articulo_codigo', 'codigo');
    }
}