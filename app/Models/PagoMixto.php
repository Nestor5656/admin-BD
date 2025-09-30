<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagoMixto extends Model
{
    use HasFactory;

    protected $table = 'pagos_mixtos';
    
    // Desactivar timestamps si no existen en la tabla
    public $timestamps = false;
    
    protected $fillable = [
        'tipo_pago',
        'monto',
        'pago_id'
    ];

    protected $casts = [
        'monto' => 'decimal:2'
    ];

    public function pago()
    {
        return $this->belongsTo(Pago::class, 'pago_id');
    }
}