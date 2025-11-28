<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reporte extends Model
{
    use HasFactory;

    protected $table = 'reportes';


    protected $fillable = [
    'user_id', 
    'direccion',
    'latitud', 
    'longitud', 
    'descripcion', 
    'estado',
    'resuelto'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}