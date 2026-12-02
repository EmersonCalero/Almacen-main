<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    use HasFactory;

    protected $table = 'movimientos';

    // El $fillable debe coincidir con la migración:
    // usuario_id (no user_id) y cantidad (si no, se guardaría siempre 0)
    protected $fillable = [
        'producto_id',
        'almacen_id',
        'usuario_id',
        'tipo_movimiento',
        'cantidad',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function almacen()
    {
        return $this->belongsTo(Almacen::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}