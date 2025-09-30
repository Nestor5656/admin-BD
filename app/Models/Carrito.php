<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    use HasFactory;

    protected $table = 'carritos';
    
    // Desactivar timestamps automáticos
    public $timestamps = false;
    
    protected $fillable = [
        'producto_id',
        'articulo_codigo',
        'cliente_ci',
        'precio',
        'cantidad'
    ];

    protected $casts = [
        'precio' => 'decimal:2'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class, 'articulo_codigo', 'codigo');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_ci', 'ci');
    }
}