<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $guarded = [];
    
    // Deshabilitar timestamps automáticos
    public $timestamps = false;

    /**
     * Relación con ProveedorProducto (tabla intermedia)
     */
    public function proveedores_productos()
    {
        return $this->hasMany(ProveedorProducto::class, 'producto_id');
    }

    /**
     * Relación con Marcas a través de la tabla intermedia
     */
    public function marcas()
    {
        return $this->belongsToMany(
            Marca::class,
            'proveedores_productos',
            'producto_id',
            'marca_id'
        );
    }

    /**
     * Relación con Categoria
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    /**
     * Relación con Capacidad
     */
    public function capacidade()
    {
        return $this->belongsTo(Capacidad::class, 'capacidade_id');
    }

    /**
     * Relación con Proveedores a través de la tabla intermedia
     */
    public function proveedores()
    {
        return $this->belongsToMany(
            Proveedor::class,
            'proveedores_productos', 
            'producto_id',
            'proveedore_id'
        )->withPivot('cantidad', 'precio', 'fecha_compra', 'capacidade_id', 'marca_id');
    }

    /**
     * Relación con Capacidades a través de la tabla intermedia
     */
    public function capacidades()
    {
        return $this->belongsToMany(
            Capacidad::class,
            'proveedores_productos',
            'producto_id',
            'capacidade_id'
        );
    }
}