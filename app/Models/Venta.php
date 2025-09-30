<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';
    
    // Desactivar timestamps si no existen en la tabla
    public $timestamps = false;
    
    protected $fillable = [
        'producto_id',
        'articulo_codigo',
        'cliente_ci',
        'pago_id',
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

    public function pago()
    {
        return $this->belongsTo(Pago::class, 'pago_id');
    }
}