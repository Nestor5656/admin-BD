<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';
    protected $primaryKey = 'ci';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ci',
        'NIT',
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'sexo',
        'telefono',
        'celular',
        'correo'
    ];

    public function ventas()
    {
        return $this->hasMany(Venta::class, 'cliente_ci', 'ci');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'cliente_ci', 'ci');
    }

    public function carritos()
    {
        return $this->hasMany(Carrito::class, 'cliente_ci', 'ci');
    }
}