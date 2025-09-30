<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProveedorProducto extends Model
{
    use HasFactory;

    protected $table = 'proveedores_productos';
    
    // Desactivar timestamps si no existen en la tabla
    public $timestamps = false;
    
    protected $fillable = [
        'proveedore_id',
        'producto_id',
        'cantidad',
        'precio',
        'fecha_compra',
        'fecha_vencimiento',
        'capacidade_id',
        'marca_id'
    ];

    protected $casts = [
        'fecha_compra' => 'date',
        'fecha_vencimiento' => 'date',
        'precio' => 'decimal:2'
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedore_id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function capacidad()
    {
        return $this->belongsTo(Capacidad::class, 'capacidade_id');
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class, 'marca_id');
    }

    public function articulos()
    {
        return $this->hasMany(Articulo::class, 'proveedores_producto_id');
    }
}