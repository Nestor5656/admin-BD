<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $table = 'pagos';
    protected $primaryKey = 'ID';
    
    // Desactivar timestamps si no existen en la tabla
    public $timestamps = false;
    
    protected $fillable = [
        'recibo',
        'fecha',
        'tipo_pago',
        'total_pagado',
        'cliente_ci'
    ];

    protected $casts = [
        'fecha' => 'date',
        'total_pagado' => 'decimal:2'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_ci', 'ci');
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class, 'pago_id');
    }

    public function pagosMixtos()
    {
        return $this->hasMany(PagoMixto::class, 'pago_id');
    }
}