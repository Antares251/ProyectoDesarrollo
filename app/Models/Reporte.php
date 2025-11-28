<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reporte extends Model
{
    use HasFactory;

    protected $table = 'reportes';

    // AQUÍ ESTÁ EL CAMBIO: Agregamos user_id y estado
    protected $fillable = [
    'user_id', 
    'direccion', // <--- AGRÉGALO AQUÍ
    'latitud', 
    'longitud', 
    'descripcion', 
    'estado',
    'resuelto'
    ];

    // Esta función conecta el reporte con el usuario (para saber quién lo creó)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}